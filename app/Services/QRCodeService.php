<?php

namespace App\Services;

use App\Models\Participant;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Color\Color;
use Illuminate\Support\Facades\Storage;

class QRCodeService
{
    /**
     * Generate QR code for participant
     */
    public function generateQRCode(Participant $participant)
    {
        try {
            // Create QR code payload
            $payload = $this->createQRPayload($participant);

            // Create QR code instance
            $qrCode = new QrCode(
                data: $payload,
                encoding: new Encoding('UTF-8'),
                errorCorrectionLevel: ErrorCorrectionLevel::Medium,
                size: 300,
                margin: 10,
                roundBlockSizeMode: RoundBlockSizeMode::Margin,
                foregroundColor: new Color(0, 0, 0),
                backgroundColor: new Color(255, 255, 255)
            );

            // Create PNG writer
            $writer = new PngWriter();

            // Generate QR code
            $result = $writer->write($qrCode);

            // Save QR code to storage
            $filename = 'qr-codes/' . $participant->event->slug . '/' . $participant->ticket_token . '.png';
            Storage::disk('public')->put($filename, $result->getString());

            // Update participant with QR code path
            $participant->update([
                'qr_code_path' => $filename
            ]);

            return $filename;

        } catch (\Exception $e) {
            \Log::error('QR Code generation failed', [
                'participant_id' => $participant->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw new \Exception('Failed to generate QR code: ' . $e->getMessage());
        }
    }

    /**
     * Create QR code payload with HMAC signature
     */
    private function createQRPayload(Participant $participant)
    {
        $data = [
            'participant_id' => $participant->id,
            'event_id' => $participant->event_id,
            'email' => $participant->email,
            'name' => $participant->name,
            'token' => $participant->ticket_token,
            'timestamp' => now()->timestamp,
        ];

        // Create HMAC signature
        $signature = hash_hmac('sha256', json_encode($data), config('app.key'));
        $data['signature'] = $signature;

        return json_encode($data);
    }

    /**
     * Verify QR code payload
     */
    public function verifyQRPayload($payload)
    {
        try {
            $data = json_decode($payload, true);
            
            if (!$data || !isset($data['signature'])) {
                return ['valid' => false, 'error' => 'Invalid QR code format'];
            }

            $signature = $data['signature'];
            unset($data['signature']);

            // Verify HMAC signature
            $expectedSignature = hash_hmac('sha256', json_encode($data), config('app.key'));
            
            if (!hash_equals($expectedSignature, $signature)) {
                return ['valid' => false, 'error' => 'Invalid QR code signature'];
            }

            // Find participant
            $participant = Participant::with(['event', 'checkin'])
                ->where('id', $data['participant_id'])
                ->where('event_id', $data['event_id'])
                ->where('ticket_token', $data['token'])
                ->whereIn('status', ['matched_activated', 'present']) // Allow both statuses
                ->first();

            if (!$participant) {
                // Try to find participant without status check for better error message
                $participantAny = Participant::where('id', $data['participant_id'])
                    ->where('event_id', $data['event_id'])
                    ->where('ticket_token', $data['token'])
                    ->first();

                if ($participantAny) {
                    return ['valid' => false, 'error' => 'Ticket not activated. Current status: ' . $participantAny->status];
                }

                return ['valid' => false, 'error' => 'Participant not found or invalid ticket'];
            }

            // Check if already checked in
            if ($participant->checkin) {
                return [
                    'valid' => true,
                    'already_checked_in' => true,
                    'participant' => $participant,
                    'checked_in_at' => $participant->checkin->checked_in_at,
                ];
            }

            return [
                'valid' => true,
                'already_checked_in' => false,
                'participant' => $participant,
            ];

        } catch (\Exception $e) {
            return ['valid' => false, 'error' => 'Failed to verify QR code: ' . $e->getMessage()];
        }
    }

    /**
     * Get QR code URL
     */
    public function getQRCodeUrl(Participant $participant)
    {
        if (!$participant->qr_code_path) {
            return null;
        }

        return Storage::disk('public')->url($participant->qr_code_path);
    }

    /**
     * Delete QR code file
     */
    public function deleteQRCode(Participant $participant)
    {
        if ($participant->qr_code_path && Storage::disk('public')->exists($participant->qr_code_path)) {
            Storage::disk('public')->delete($participant->qr_code_path);
        }
    }
}
