# Tournament Bracket System - Design Document

## Overview

The Tournament Bracket System will be integrated into the existing event management application as an extension of the Competition module. It will provide a visual bracket interface for managing single-elimination tournaments with support for both individual and team competitions, automatic bye handling, manual seeding, and real-time bracket updates.

## Architecture

### High-Level Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                     Presentation Layer                       │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │ Bracket View │  │ Seeding UI   │  │ Public View  │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
└─────────────────────────────────────────────────────────────┘
                            │
┌─────────────────────────────────────────────────────────────┐
│                     Application Layer                        │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │   Bracket    │  │    Match     │  │   Export     │      │
│  │  Controller  │  │  Controller  │  │   Service    │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
└─────────────────────────────────────────────────────────────┘
                            │
┌─────────────────────────────────────────────────────────────┐
│                      Business Layer                          │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │   Bracket    │  │     Bye      │  │   Seeding    │      │
│  │   Service    │  │   Handler    │  │   Service    │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
└─────────────────────────────────────────────────────────────┘
                            │
┌─────────────────────────────────────────────────────────────┐
│                       Data Layer                             │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │   Bracket    │  │    Match     │  │ Competition  │      │
│  │    Model     │  │    Model     │  │    Model     │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
└─────────────────────────────────────────────────────────────┘
```

### Component Interaction Flow

1. **Bracket Creation**: User initiates bracket creation → BracketService retrieves participants → ByeHandler calculates byes → BracketService generates bracket structure
2. **Seeding**: User reorders participants → SeedingService updates seed positions → BracketService regenerates bracket with new seeding
3. **Match Result**: User inputs winner → MatchController validates → BracketService advances winner to next round → View updates
4. **Public View**: Public accesses bracket URL → BracketController loads bracket → View renders read-only bracket

## Components and Interfaces

### 1. Database Schema

#### Brackets Table
```sql
CREATE TABLE brackets (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    competition_id BIGINT NOT NULL,
    total_participants INT NOT NULL,
    total_rounds INT NOT NULL,
    is_published BOOLEAN DEFAULT FALSE,
    settings JSON NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (competition_id) REFERENCES competitions(id) ON DELETE CASCADE
);
```

#### Matches Table
```sql
CREATE TABLE matches (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    bracket_id BIGINT NOT NULL,
    round_number INT NOT NULL,
    match_number INT NOT NULL,
    position INT NOT NULL,
    participant1_id BIGINT NULL,
    participant1_type ENUM('participant', 'team') NULL,
    participant1_name VARCHAR(255) NULL,
    participant2_id BIGINT NULL,
    participant2_type ENUM('participant', 'team') NULL,
    participant2_name VARCHAR(255) NULL,
    winner_id BIGINT NULL,
    winner_type ENUM('participant', 'team') NULL,
    score1 VARCHAR(50) NULL,
    score2 VARCHAR(50) NULL,
    is_bye BOOLEAN DEFAULT FALSE,
    next_match_id BIGINT NULL,
    status ENUM('pending', 'in_progress', 'completed') DEFAULT 'pending',
    played_at TIMESTAMP NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (bracket_id) REFERENCES brackets(id) ON DELETE CASCADE,
    FOREIGN KEY (next_match_id) REFERENCES matches(id) ON DELETE SET NULL
);
```

#### Bracket Seeds Table
```sql
CREATE TABLE bracket_seeds (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    bracket_id BIGINT NOT NULL,
    participant_id BIGINT NULL,
    participant_type ENUM('participant', 'team') NOT NULL,
    participant_name VARCHAR(255) NOT NULL,
    seed_position INT NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (bracket_id) REFERENCES brackets(id) ON DELETE CASCADE,
    UNIQUE KEY unique_seed (bracket_id, seed_position)
);
```

### 2. Models

#### Bracket Model
```php
class Bracket extends Model
{
    protected $fillable = [
        'competition_id',
        'total_participants',
        'total_rounds',
        'is_published',
        'settings'
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'settings' => 'array'
    ];

    public function competition(): BelongsTo
    public function matches(): HasMany
    public function seeds(): HasMany
    public function getPublicUrl(): string
    public function calculateTotalRounds(int $participantCount): int
    public function isComplete(): bool
}
```

#### Match Model
```php
class Match extends Model
{
    protected $fillable = [
        'bracket_id',
        'round_number',
        'match_number',
        'position',
        'participant1_id',
        'participant1_type',
        'participant1_name',
        'participant2_id',
        'participant2_type',
        'participant2_name',
        'winner_id',
        'winner_type',
        'score1',
        'score2',
        'is_bye',
        'next_match_id',
        'status',
        'played_at'
    ];

    protected $casts = [
        'is_bye' => 'boolean',
        'played_at' => 'datetime'
    ];

    public function bracket(): BelongsTo
    public function nextMatch(): BelongsTo
    public function setWinner(int $winnerId, string $winnerType): void
    public function getParticipant1DisplayName(): string
    public function getParticipant2DisplayName(): string
}
```

#### BracketSeed Model
```php
class BracketSeed extends Model
{
    protected $fillable = [
        'bracket_id',
        'participant_id',
        'participant_type',
        'participant_name',
        'seed_position'
    ];

    public function bracket(): BelongsTo
}
```

### 3. Services

#### BracketService
```php
class BracketService
{
    public function createBracket(Competition $competition): Bracket
    public function generateMatches(Bracket $bracket, array $seeds): void
    public function regenerateBracket(Bracket $bracket, array $newSeeds): void
    public function advanceWinner(Match $match, int $winnerId, string $winnerType): void
    public function resetBracket(Bracket $bracket): void
    public function getBracketStructure(Bracket $bracket): array
    private function calculateNextMatchPosition(int $currentRound, int $currentPosition): int
}
```

#### ByeHandler
```php
class ByeHandler
{
    public function calculateByes(int $participantCount): int
    public function distributeByes(array $seeds, int $byeCount): array
    public function assignByeToMatch(Match $match, BracketSeed $seed): void
    private function getNextPowerOfTwo(int $number): int
}
```

#### SeedingService
```php
class SeedingService
{
    public function getDefaultSeeding(Competition $competition): array
    public function applyStandardSeeding(array $participants): array
    public function updateSeeding(Bracket $bracket, array $newOrder): void
    private function getStandardSeedPairings(int $totalSeeds): array
}
```

#### BracketExportService
```php
class BracketExportService
{
    public function exportToPng(Bracket $bracket): string
    public function exportToPdf(Bracket $bracket): string
    private function generateBracketHtml(Bracket $bracket): string
    private function convertHtmlToImage(string $html): string
}
```

### 4. Controllers

#### BracketController
```php
class BracketController extends Controller
{
    public function create(Event $event, Competition $competition): View
    public function store(Request $request, Event $event, Competition $competition): RedirectResponse
    public function show(Event $event, Competition $competition, Bracket $bracket): View
    public function edit(Event $event, Competition $competition, Bracket $bracket): View
    public function update(Request $request, Event $event, Competition $competition, Bracket $bracket): RedirectResponse
    public function destroy(Event $event, Competition $competition, Bracket $bracket): RedirectResponse
    public function togglePublish(Event $event, Competition $competition, Bracket $bracket): RedirectResponse
    public function seeding(Event $event, Competition $competition, Bracket $bracket): View
    public function updateSeeding(Request $request, Event $event, Competition $competition, Bracket $bracket): RedirectResponse
}
```

#### MatchController
```php
class MatchController extends Controller
{
    public function updateResult(Request $request, Event $event, Competition $competition, Bracket $bracket, Match $match): RedirectResponse
    public function swapParticipants(Request $request, Event $event, Competition $competition, Bracket $bracket): RedirectResponse
}
```

#### PublicBracketController
```php
class PublicBracketController extends Controller
{
    public function show(string $eventSlug, int $competitionId, int $bracketId): View
}
```

### 5. Views

#### Bracket Management Views
- `resources/views/client/brackets/create.blade.php` - Bracket creation form
- `resources/views/client/brackets/show.blade.php` - Bracket visualization and management
- `resources/views/client/brackets/seeding.blade.php` - Seeding interface with drag-and-drop
- `resources/views/client/brackets/edit.blade.php` - Bracket editing interface

#### Public Views
- `resources/views/public/bracket.blade.php` - Public bracket view

#### Components
- `resources/views/components/bracket-match.blade.php` - Single match component
- `resources/views/components/bracket-round.blade.php` - Round column component
- `resources/views/components/bracket-tree.blade.php` - Full bracket tree visualization

## Data Models

### Bracket Data Structure
```json
{
  "id": 1,
  "competition_id": 5,
  "total_participants": 13,
  "total_rounds": 4,
  "is_published": true,
  "settings": {
    "allow_manual_editing": true,
    "show_scores": true
  },
  "rounds": [
    {
      "round_number": 1,
      "round_name": "Round of 16",
      "matches": [
        {
          "match_id": 1,
          "participant1": "Team A",
          "participant2": "Team B",
          "winner": null,
          "is_bye": false
        }
      ]
    }
  ]
}
```

### Seeding Algorithm

Standard tournament seeding for power-of-2 brackets:
- 1 vs 16, 8 vs 9
- 4 vs 13, 5 vs 12
- 2 vs 15, 7 vs 10
- 3 vs 14, 6 vs 11

For non-power-of-2 participants, byes are distributed to top seeds.

## Error Handling

### Validation Rules
1. **Bracket Creation**: Minimum 2 participants required
2. **Match Result**: Winner must be one of the two participants in the match
3. **Seeding**: All participants must be assigned unique seed positions
4. **Bracket Editing**: Cannot modify completed matches
5. **Publishing**: Bracket must have at least first round matches defined

### Error Scenarios
- **Insufficient Participants**: Display error message and prevent bracket creation
- **Invalid Winner Selection**: Show validation error and prevent submission
- **Concurrent Updates**: Use optimistic locking to prevent race conditions
- **Missing Next Match**: Log error and notify admin if bracket structure is corrupted

## Testing Strategy

### Unit Tests
- `BracketServiceTest`: Test bracket generation, bye calculation, winner advancement
- `ByeHandlerTest`: Test bye distribution algorithms
- `SeedingServiceTest`: Test seeding patterns and reordering
- `MatchModelTest`: Test winner assignment and status transitions

### Integration Tests
- `BracketCreationTest`: Test full bracket creation flow from UI to database
- `MatchResultTest`: Test match result input and winner advancement
- `BracketPublishTest`: Test public bracket access and permissions

### Feature Tests
- `BracketManagementTest`: Test complete bracket lifecycle (create, seed, play, complete)
- `BracketEditingTest`: Test manual bracket modifications
- `PublicBracketTest`: Test public bracket viewing and real-time updates

### UI Tests
- Test drag-and-drop seeding interface
- Test bracket visualization rendering on different screen sizes
- Test match result input forms
- Test export functionality

## Performance Considerations

1. **Lazy Loading**: Load matches by round to reduce initial page load
2. **Caching**: Cache bracket structure for public views
3. **Database Indexing**: Index on `bracket_id`, `round_number`, `status`
4. **Query Optimization**: Use eager loading for bracket with matches and participants
5. **Real-time Updates**: Use polling or WebSockets for live bracket updates (optional)

## Security Considerations

1. **Authorization**: Only event organizers can create/edit brackets
2. **Public Access**: Published brackets are read-only for public
3. **Input Validation**: Validate all match results and participant assignments
4. **CSRF Protection**: All bracket modification forms include CSRF tokens
5. **SQL Injection**: Use Eloquent ORM and parameterized queries

## UI/UX Design

### Bracket Visualization
- Horizontal tree layout with rounds as columns
- Visual connectors between matches
- Color coding: Pending (gray), In Progress (blue), Completed (green)
- Hover effects to highlight match paths
- Responsive design with horizontal scroll on mobile

### Seeding Interface
- Drag-and-drop participant list
- Visual seed numbers
- Preview of bracket structure
- Save and regenerate buttons

### Match Result Input
- Click on match to open result modal
- Select winner with radio buttons
- Optional score input fields
- Confirm and cancel buttons

## Future Enhancements

1. **Double Elimination**: Support for losers bracket
2. **Swiss System**: Alternative tournament format
3. **Live Streaming Integration**: Embed live match streams
4. **Notifications**: Email/SMS notifications for upcoming matches
5. **Statistics**: Track participant performance across tournaments
6. **Bracket Templates**: Save and reuse bracket configurations
