<?php

namespace App\Services;

use App\Models\Participant;
use App\Models\Event;

class MatchingService
{
    /**
     * Find and match registration data with roster participant
     * Returns the matched roster participant or null
     */
    public function findRosterMatch(Event $event, array $registrationData)
    {
        // Get all roster participants for this event
        $rosterParticipants = $event->participants()
            ->where('is_from_roster', true)
            ->where('status', 'pending') // Only match with pending roster entries
            ->get();

        if ($rosterParticipants->isEmpty()) {
            return [
                'matched' => false,
                'participant' => null,
                'score' => 0,
                'notes' => 'No roster available for matching.',
                'action' => 'reject', // Reject if no roster exists
            ];
        }

        $bestMatch = null;
        $bestScore = 0;
        $matchNotes = [];

        foreach ($rosterParticipants as $rosterParticipant) {
            $score = $this->calculateMatchScoreFromData($registrationData, $rosterParticipant);

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestMatch = $rosterParticipant;
            }
        }

        // Determine action based on score
        if ($bestScore >= 0.8) {
            // High confidence match - auto-activate
            $matchNotes[] = "High confidence match with roster participant: {$bestMatch->name} (Department: {$bestMatch->department})";
            return [
                'matched' => true,
                'participant' => $bestMatch,
                'score' => $bestScore,
                'notes' => implode(' ', $matchNotes),
                'action' => 'activate',
            ];
        } elseif ($bestScore >= 0.6) {
            // Medium confidence - needs review
            $matchNotes[] = "Potential match found with roster participant: {$bestMatch->name} (score: " . round($bestScore * 100) . "%). Manual review required.";
            return [
                'matched' => true,
                'participant' => $bestMatch,
                'score' => $bestScore,
                'notes' => implode(' ', $matchNotes),
                'action' => 'review',
            ];
        } else {
            // No match - reject registration
            $matchNotes[] = "No match found in roster. Registration rejected.";
            return [
                'matched' => false,
                'participant' => null,
                'score' => $bestScore,
                'notes' => implode(' ', $matchNotes),
                'action' => 'reject',
            ];
        }
    }

    /**
     * Match a participant against the roster (legacy method for backward compatibility)
     */
    public function matchParticipant(Participant $participant)
    {
        $event = $participant->event;

        // Get all roster participants for this event
        $rosterParticipants = $event->participants()
            ->where('is_from_roster', true)
            ->get();

        if ($rosterParticipants->isEmpty()) {
            return [
                'status' => 'pending',
                'score' => 0,
                'notes' => 'No roster available for matching.',
                'matched_participant' => null,
            ];
        }

        $bestMatch = null;
        $bestScore = 0;
        $matchNotes = [];

        foreach ($rosterParticipants as $rosterParticipant) {
            $score = $this->calculateMatchScore($participant, $rosterParticipant);

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestMatch = $rosterParticipant;
            }
        }

        // Determine status based on score
        if ($bestScore >= 0.9) {
            // Hard match - very high confidence
            $status = 'matched_activated';
            $matchNotes[] = "High confidence match with roster participant: {$bestMatch->name}";
        } elseif ($bestScore >= 0.7) {
            // Soft match - needs review
            $status = 'pending';
            $matchNotes[] = "Potential match found with roster participant: {$bestMatch->name} (score: " . round($bestScore * 100) . "%)";
        } else {
            // No match
            $status = 'pending';
            $matchNotes[] = "No strong match found in roster. Manual review required.";
        }

        return [
            'status' => $status,
            'score' => $bestScore,
            'notes' => implode(' ', $matchNotes),
            'matched_participant' => $bestMatch,
        ];
    }

    /**
     * Calculate match score between registration data and roster participant
     */
    private function calculateMatchScoreFromData(array $registrationData, Participant $rosterParticipant)
    {
        $score = 0;
        $weights = [];

        // Name matching (highest priority - 40%)
        $nameWeight = 0.4;
        $weights['name'] = $nameWeight;
        $nameSimilarity = $this->calculateNameSimilarity(
            $registrationData['name'] ?? '',
            $rosterParticipant->name
        );
        $score += $nameSimilarity * $nameWeight;

        // Email exact match (high priority - 30%)
        if (!empty($registrationData['email']) && !empty($rosterParticipant->email)) {
            $emailWeight = 0.3;
            $weights['email'] = $emailWeight;
            if (strtolower(trim($registrationData['email'])) === strtolower(trim($rosterParticipant->email))) {
                $score += $emailWeight;
            }
        }

        // Phone exact match (medium priority - 20%)
        if (!empty($registrationData['phone']) && !empty($rosterParticipant->phone)) {
            $phoneWeight = 0.2;
            $weights['phone'] = $phoneWeight;
            if ($this->normalizePhone($registrationData['phone']) === $this->normalizePhone($rosterParticipant->phone)) {
                $score += $phoneWeight;
            }
        }

        // Department match (low priority - 10%)
        // Note: We don't heavily weight department because user might select wrong one
        if (!empty($registrationData['department']) && !empty($rosterParticipant->department)) {
            $deptWeight = 0.1;
            $weights['department'] = $deptWeight;
            if (strtolower(trim($registrationData['department'])) === strtolower(trim($rosterParticipant->department))) {
                $score += $deptWeight;
            }
        }

        // Normalize score based on available fields
        $totalWeight = array_sum($weights);
        return $totalWeight > 0 ? $score / $totalWeight : 0;
    }

    /**
     * Calculate match score between two participants
     */
    private function calculateMatchScore(Participant $registrant, Participant $rosterParticipant)
    {
        $score = 0;
        $totalWeight = 0;

        // Email exact match (highest weight)
        $emailWeight = 0.5;
        $totalWeight += $emailWeight;
        if (strtolower($registrant->email ?? '') === strtolower($rosterParticipant->email ?? '')) {
            $score += $emailWeight;
        }

        // Phone exact match (high weight)
        $phoneWeight = 0.3;
        $totalWeight += $phoneWeight;
        if ($this->normalizePhone($registrant->phone) === $this->normalizePhone($rosterParticipant->phone)) {
            $score += $phoneWeight;
        }

        // Name similarity (medium weight)
        $nameWeight = 0.2;
        $totalWeight += $nameWeight;
        $nameSimilarity = $this->calculateNameSimilarity($registrant->name, $rosterParticipant->name);
        $score += $nameSimilarity * $nameWeight;

        // Additional field matches (lower weight each)
        $additionalFields = ['company', 'birth_date', 'category'];
        $fieldWeight = 0.1 / count($additionalFields);

        foreach ($additionalFields as $field) {
            $totalWeight += $fieldWeight;

            $registrantValue = $registrant->registration_data[$field] ?? null;
            $rosterValue = $rosterParticipant->roster_data[$field] ?? null;

            if ($registrantValue && $rosterValue) {
                if (strtolower(trim($registrantValue)) === strtolower(trim($rosterValue))) {
                    $score += $fieldWeight;
                }
            }
        }

        // Normalize score
        return $totalWeight > 0 ? $score / $totalWeight : 0;
    }

    /**
     * Calculate name similarity using Levenshtein distance
     */
    private function calculateNameSimilarity($name1, $name2)
    {
        $name1 = strtolower(trim($name1));
        $name2 = strtolower(trim($name2));
        
        if ($name1 === $name2) {
            return 1.0;
        }

        $maxLength = max(strlen($name1), strlen($name2));
        if ($maxLength === 0) {
            return 0;
        }

        $distance = levenshtein($name1, $name2);
        return 1 - ($distance / $maxLength);
    }

    /**
     * Normalize phone number for comparison
     */
    private function normalizePhone($phone)
    {
        if (!$phone) {
            return '';
        }

        // Remove all non-numeric characters
        $normalized = preg_replace('/[^0-9]/', '', $phone);
        
        // Remove leading country codes (62 for Indonesia, 1 for US, etc.)
        if (strlen($normalized) > 10) {
            if (substr($normalized, 0, 2) === '62') {
                $normalized = '0' . substr($normalized, 2);
            } elseif (substr($normalized, 0, 1) === '1' && strlen($normalized) === 11) {
                $normalized = substr($normalized, 1);
            }
        }

        return $normalized;
    }

    /**
     * Check for duplicate registration
     */
    public function checkDuplicate(Participant $participant)
    {
        $existing = $participant->event->participants()
            ->where('email', $participant->email)
            ->where('id', '!=', $participant->id)
            ->where('status', 'matched_activated')
            ->first();

        return $existing;
    }
}
