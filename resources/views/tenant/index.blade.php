<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ucfirst($tenantId) }} Tenant Days</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f6efe7;
            --panel: #fffaf4;
            --ink: #1f2933;
            --muted: #52606d;
            --accent: #0f766e;
            --line: #d9c7b8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Georgia, "Times New Roman", serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(15, 118, 110, 0.14), transparent 28%),
                linear-gradient(160deg, #f6efe7 0%, #efe1d4 100%);
        }

        main {
            max-width: 880px;
            margin: 0 auto;
            padding: 48px 20px 64px;
        }

        .hero {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 20px 60px rgba(31, 41, 51, 0.08);
        }

        .eyebrow {
            margin: 0 0 12px;
            font-size: 0.8rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--accent);
        }

        h1 {
            margin: 0;
            font-size: clamp(2.2rem, 5vw, 4rem);
            line-height: 0.95;
        }

        .lede {
            max-width: 56ch;
            margin: 18px 0 0;
            font-size: 1.05rem;
            line-height: 1.7;
            color: var(--muted);
        }

        .bar-link {
            display: inline-flex;
            margin-top: 20px;
            padding: 10px 16px;
            border-radius: 999px;
            background: var(--accent);
            color: #f8fffe;
            text-decoration: none;
            font-size: 0.95rem;
        }

        .days {
            margin-top: 28px;
            display: grid;
            gap: 14px;
        }

        .day-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 18px 20px;
            background: rgba(255, 250, 244, 0.82);
            border: 1px solid var(--line);
            border-radius: 18px;
        }

        .day-date {
            font-size: 1.1rem;
        }

        .day-meta {
            color: var(--muted);
            font-size: 0.92rem;
        }

        @media (max-width: 640px) {
            .hero {
                padding: 24px;
            }

            .day-card {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <main>
        <section class="hero">
            <p class="eyebrow">Tenant {{ $tenantId }}</p>
            <h1>Day Index</h1>
            <p class="lede">
                This is the shared tenant index page. Tenants use this as the standard listing view,
                while bar also has a separate tenant-specific page for its visibility flag.
            </p>

            @if ($tenantId === 'bar')
                <a class="bar-link" href="{{ route('tenant.bar.index') }}">Open bar-specific index</a>
            @endif
        </section>

        <section class="days" aria-label="Days">
            @forelse ($days as $day)
                <article class="day-card">
                    <strong class="day-date">{{ $day->date->format('F j, Y') }}</strong>
                    <span class="day-meta">Tenant: {{ $tenantId }}</span>
                </article>
            @empty
                <article class="day-card">
                    <strong class="day-date">No days found</strong>
                    <span class="day-meta">Seed this tenant to populate the index.</span>
                </article>
            @endforelse
        </section>
    </main>
</body>
</html>