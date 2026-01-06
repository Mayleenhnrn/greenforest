<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tournament Bracket - {{ $event->name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: white;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #f97316;
            padding-bottom: 20px;
        }

        .header h1 {
            color: #f97316;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .header .event-info {
            font-size: 18px;
            color: #4b5563;
            margin-bottom: 5px;
        }

        .header .export-date {
            font-size: 14px;
            color: #9ca3af;
        }

        .bracket-info {
            display: flex;
            justify-content: space-around;
            margin-bottom: 30px;
            padding: 15px;
            background: #f3f4f6;
            border-radius: 8px;
        }

        .bracket-info-item {
            text-align: center;
        }

        .bracket-info-item .label {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 5px;
        }

        .bracket-info-item .value {
            font-size: 18px;
            font-weight: bold;
            color: #1f2937;
        }

        @if($winner)
        .winner-banner {
            background: linear-gradient(to right, #fbbf24, #f59e0b);
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 30px;
            border: 3px solid #d97706;
        }

        .winner-banner .trophy {
            font-size: 48px;
            margin-bottom: 10px;
        }

        .winner-banner h2 {
            font-size: 24px;
            color: #1f2937;
            margin-bottom: 10px;
        }

        .winner-banner .winner-name {
            font-size: 32px;
            font-weight: bold;
            color: #1f2937;
        }
        @endif

        .bracket-container {
            display: flex;
            gap: 40px;
            overflow-x: auto;
            padding: 20px 0;
        }

        .round {
            display: flex;
            flex-direction: column;
            justify-content: space-around;
            min-width: 200px;
        }

        .round-header {
            text-align: center;
            font-weight: bold;
            font-size: 16px;
            color: #f97316;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #fed7aa;
        }

        .match {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .match.completed {
            border-color: #10b981;
        }

        .match.pending {
            border-color: #e5e7eb;
        }

        .participant {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .participant:last-child {
            border-bottom: none;
        }

        .participant.winner {
            background: #d1fae5;
            font-weight: bold;
        }

        .participant.bye {
            background: #f3f4f6;
            color: #9ca3af;
            font-style: italic;
        }

        .participant-name {
            flex: 1;
            font-size: 14px;
        }

        .participant-seed {
            font-size: 12px;
            color: #6b7280;
            margin-right: 8px;
        }

        .participant-score {
            font-size: 14px;
            font-weight: bold;
            color: #1f2937;
            margin-left: 8px;
        }

        .match-status {
            padding: 8px;
            text-align: center;
            font-size: 11px;
            background: #f3f4f6;
            color: #6b7280;
        }

        .match-status.completed {
            background: #d1fae5;
            color: #059669;
        }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #e5e7eb;
            text-align: center;
            font-size: 12px;
            color: #9ca3af;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🏆 Tournament Bracket</h1>
        <div class="event-info">{{ $event->name }}</div>
        <div class="event-info">{{ $competition->name }}</div>
        <div class="export-date">Exported on {{ $exportDate }}</div>
    </div>

    <div class="bracket-info">
        <div class="bracket-info-item">
            <div class="label">Total Participants</div>
            <div class="value">{{ $bracket->total_participants }}</div>
        </div>
        <div class="bracket-info-item">
            <div class="label">Total Rounds</div>
            <div class="value">{{ $bracket->total_rounds }}</div>
        </div>
        <div class="bracket-info-item">
            <div class="label">Status</div>
            <div class="value">{{ $bracket->isComplete() ? 'Complete' : 'In Progress' }}</div>
        </div>
    </div>

    @if($winner)
    <div class="winner-banner">
        <div class="trophy">🏆</div>
        <h2>Tournament Winner</h2>
        <div class="winner-name">{{ $winner['name'] }}</div>
    </div>
    @endif

    <div class="bracket-container">
        @foreach($bracketStructure as $round)
        <div class="round">
            <div class="round-header">{{ $round['round_name'] }}</div>
            
            @foreach($round['matches'] as $match)
            <div class="match {{ $match['status'] }}">
                <div class="participant {{ $match['winner']['id'] === $match['participant1']['id'] && $match['winner']['id'] ? 'winner' : '' }} {{ $match['participant1']['name'] === 'BYE' ? 'bye' : '' }}">
                    @if($match['participant1']['name'])
                        <span class="participant-name">{{ $match['participant1']['name'] }}</span>
                        @if($match['score1'])
                            <span class="participant-score">{{ $match['score1'] }}</span>
                        @endif
                    @else
                        <span class="participant-name" style="color: #9ca3af;">TBD</span>
                    @endif
                </div>
                
                <div class="participant {{ $match['winner']['id'] === $match['participant2']['id'] && $match['winner']['id'] ? 'winner' : '' }} {{ $match['participant2']['name'] === 'BYE' ? 'bye' : '' }}">
                    @if($match['participant2']['name'])
                        <span class="participant-name">{{ $match['participant2']['name'] }}</span>
                        @if($match['score2'])
                            <span class="participant-score">{{ $match['score2'] }}</span>
                        @endif
                    @else
                        <span class="participant-name" style="color: #9ca3af;">TBD</span>
                    @endif
                </div>
                
                @if($match['is_bye'])
                <div class="match-status">BYE</div>
                @elseif($match['status'] === 'completed')
                <div class="match-status completed">COMPLETED</div>
                @else
                <div class="match-status">PENDING</div>
                @endif
            </div>
            @endforeach
        </div>
        @endforeach
    </div>

    <div class="footer">
        Generated by Event Management System
    </div>
</body>
</html>
