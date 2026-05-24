<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bar Tenant Visibility Index</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f3f7fb;
            --panel: rgba(255, 255, 255, 0.78);
            --ink: #102a43;
            --muted: #486581;
            --accent: #b45309;
            --accent-soft: #f59e0b;
            --line: rgba(16, 42, 67, 0.12);
            --visible: #166534;
            --hidden: #9a3412;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Palatino Linotype", "Book Antiqua", serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top right, rgba(245, 158, 11, 0.18), transparent 25%),
                radial-gradient(circle at bottom left, rgba(37, 99, 235, 0.12), transparent 30%),
                linear-gradient(180deg, #edf4ff 0%, #f9efe2 100%);
        }

        main {
            max-width: 980px;
            margin: 0 auto;
            padding: 48px 20px 64px;
        }

        .hero {
            padding: 30px;
            border: 1px solid var(--line);
            border-radius: 28px;
            background: var(--panel);
            backdrop-filter: blur(12px);
            box-shadow: 0 28px 70px rgba(16, 42, 67, 0.12);
        }

        .eyebrow {
            margin: 0 0 10px;
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: 0.18em;
            font-size: 0.8rem;
        }

        h1 {
            margin: 0;
            font-size: clamp(2.4rem, 5vw, 4.4rem);
            line-height: 0.95;
        }

        .lede {
            max-width: 58ch;
            margin: 16px 0 0;
            color: var(--muted);
            line-height: 1.7;
            font-size: 1.04rem;
        }

        .back-link {
            display: inline-flex;
            margin-top: 18px;
            color: var(--ink);
            text-decoration: none;
            border-bottom: 1px solid currentColor;
        }

        .days {
            margin-top: 30px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }

        .day-card {
            padding: 22px;
            border-radius: 24px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.7);
        }

        .day-card h2 {
            margin: 0 0 10px;
            font-size: 1.2rem;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .pill.visible {
            background: rgba(22, 101, 52, 0.12);
            color: var(--visible);
        }

        .pill.hidden {
            background: rgba(154, 52, 18, 0.12);
            color: var(--hidden);
        }
    </style>
</head>
<body>
    <main>
        <section class="hero">
            <p class="eyebrow">Tenant {{ $tenantId }}</p>
            <h1>Bar Visibility Index</h1>
            <p class="lede">
                This page is only for the bar tenant. It exposes the additional visibility flag that does not
                exist in the shared tenant schema.
            </p>
            <a class="back-link" href="{{ route('tenant.index') }}">Open shared tenant index</a>
        </section>

        <section class="days" aria-label="Bar days">
            @foreach ($days as $day)
                <article class="day-card">
                    <h2>{{ $day->date->format('F j, Y') }}</h2>
                    <span class="pill {{ $day->visible ? 'visible' : 'hidden' }}">
                        {{ $day->visible ? 'Visible' : 'Hidden' }}
                    </span>
                </article>
            @endforeach
        </section>
    </main>
</body>
</html>