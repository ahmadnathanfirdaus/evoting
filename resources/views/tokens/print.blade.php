<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting Tokens - {{ $election->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
        }

        .token-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .token-card {
            border: 2px solid #000;
            padding: 15px;
            text-align: center;
            border-radius: 8px;
            background: #f9f9f9;
        }

        .token-code {
            font-size: 24px;
            font-weight: bold;
            font-family: 'Courier New', monospace;
            margin: 10px 0;
            letter-spacing: 2px;
        }

        .token-info {
            font-size: 12px;
            color: #666;
            margin-top: 10px;
        }

        .election-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Voting Tokens</h1>
        <h2>{{ $election->name }}</h2>
        <p>Total Tokens: {{ $tokens->count() }} | Generated: {{ now()->format('M d, Y H:i') }}</p>
        <div class="no-print">
            <button onclick="window.print()"
                style="padding: 10px 20px; font-size: 16px; background: #007cba; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Print Tokens
            </button>
            <a href="{{ route('elections.tokens.index', $election) }}"
                style="margin-left: 10px; padding: 10px 20px; background: #666; color: white; text-decoration: none; border-radius: 4px;">
                Back to Token Management
            </a>
        </div>
    </div>

    <div class="token-grid">
        @foreach ($tokens as $token)
            <div class="token-card">
                <div class="token-code">{{ $token->token_code }}</div>
            </div>
        @endforeach
    </div>

    @if ($tokens->isEmpty())
        <div style="text-align: center; color: #666; margin-top: 50px;">
            <p>No unused tokens available for printing.</p>
            <a href="{{ route('elections.tokens.index', $election) }}">Generate tokens first</a>
        </div>
    @endif
</body>

</html>
