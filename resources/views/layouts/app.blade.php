<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Form Builder' }}</title>
        <style>
            :root {
                color-scheme: light;
                --bg: #f3efe7;
                --bg-strong: #e4d6c6;
                --panel: rgba(255, 252, 246, 0.92);
                --panel-solid: #fffdf8;
                --line: #d9ccb8;
                --line-strong: #b89f7f;
                --text: #1d1f1c;
                --muted: #6e6e62;
                --accent: #b85c38;
                --accent-deep: #934223;
                --accent-soft: #f3d4c4;
                --success: #40644a;
                --danger: #b23a2c;
                --shadow: 0 24px 80px rgba(80, 57, 30, 0.14);
            }

            * {
                box-sizing: border-box;
            }

            html {
                scroll-behavior: smooth;
            }

            body {
                margin: 0;
                font-family: Georgia, "Times New Roman", serif;
                color: var(--text);
                background:
                    radial-gradient(circle at top left, rgba(184, 92, 56, 0.15), transparent 26%),
                    radial-gradient(circle at right 10%, rgba(235, 214, 191, 0.75), transparent 24%),
                    linear-gradient(180deg, #faf7f0 0%, var(--bg) 100%);
                min-height: 100vh;
            }

            a {
                color: inherit;
                text-decoration: none;
            }

            .page-shell {
                width: min(1180px, calc(100% - 32px));
                margin: 0 auto;
                padding: 24px 0 40px;
            }

            .topbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 16px;
                margin-bottom: 24px;
                padding: 18px 22px;
                border: 1px solid rgba(184, 159, 127, 0.5);
                border-radius: 24px;
                background: rgba(255, 252, 246, 0.68);
                box-shadow: var(--shadow);
                backdrop-filter: blur(16px);
            }

            .brand h1,
            .brand p {
                margin: 0;
            }

            .brand h1 {
                font-size: clamp(1.75rem, 4vw, 2.7rem);
                letter-spacing: -0.03em;
            }

            .brand p {
                margin-top: 6px;
                color: var(--muted);
            }

            .topbar-actions {
                display: flex;
                gap: 12px;
                flex-wrap: wrap;
            }

            .btn,
            button.btn {
                appearance: none;
                border: 1px solid transparent;
                border-radius: 999px;
                background: var(--panel-solid);
                color: var(--text);
                cursor: pointer;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                padding: 12px 18px;
                font: inherit;
                font-weight: 700;
                transition: transform 180ms ease, box-shadow 180ms ease, background 180ms ease;
                box-shadow: 0 12px 24px rgba(80, 57, 30, 0.08);
            }

            .btn:hover,
            button.btn:hover {
                transform: translateY(-1px);
            }

            .btn-primary {
                background: linear-gradient(135deg, var(--accent), var(--accent-deep));
                color: #fff;
            }

            .btn-ghost {
                border-color: var(--line);
                background: rgba(255, 255, 255, 0.82);
            }

            .btn-danger {
                background: #fff1ef;
                border-color: #edb2ab;
                color: var(--danger);
            }

            .panel {
                background: var(--panel);
                border: 1px solid rgba(185, 163, 135, 0.56);
                border-radius: 28px;
                box-shadow: var(--shadow);
                backdrop-filter: blur(14px);
            }

            .status,
            .errors {
                margin-bottom: 16px;
                padding: 14px 18px;
                border-radius: 18px;
                border: 1px solid;
            }

            .status {
                background: #edf8ef;
                border-color: #9fc6a7;
                color: var(--success);
            }

            .errors {
                background: #fff2ef;
                border-color: #ebb2aa;
                color: var(--danger);
            }

            .errors ul {
                margin: 0;
                padding-left: 18px;
            }

            .chip {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 7px 11px;
                border-radius: 999px;
                background: var(--accent-soft);
                color: var(--accent-deep);
                font-size: 0.9rem;
                font-weight: 700;
            }

            .empty-state {
                padding: 42px;
                text-align: center;
                color: var(--muted);
            }

            .field,
            .field textarea,
            .field select,
            .field input {
                font: inherit;
            }

            .field label {
                display: block;
                margin-bottom: 8px;
                font-weight: 700;
            }

            .field input[type="text"],
            .field input[type="email"],
            .field input[type="number"],
            .field textarea,
            .field select {
                width: 100%;
                padding: 12px 14px;
                border-radius: 14px;
                border: 1px solid var(--line);
                background: #fff;
            }

            .field textarea {
                min-height: 120px;
                resize: vertical;
            }

            .grid-two {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }

            .mono {
                font-family: "SFMono-Regular", Consolas, "Liberation Mono", monospace;
            }

            .helper {
                margin-top: 6px;
                color: var(--muted);
                font-size: 0.92rem;
            }

            .hidden {
                display: none !important;
            }

            @media (max-width: 900px) {
                .grid-two {
                    grid-template-columns: 1fr;
                }

                .topbar {
                    flex-direction: column;
                    align-items: flex-start;
                }
            }
        </style>
        @stack('styles')
    </head>
    <body>
        <div class="page-shell">
            <header class="topbar">
                <div class="brand">
                    <h1>Dynamic Form Builder</h1>
                    <p>Multi-domain Laravel CRUD with sortable schema, live preview, and Blade export.</p>
                </div>

                <div class="topbar-actions">
                    <a href="{{ route('forms.index') }}" class="btn btn-ghost">All Forms</a>
                    <a href="{{ route('forms.create') }}" class="btn btn-primary">New Form</a>
                </div>
            </header>

            @if (session('status'))
                <div class="status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="errors">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>

        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.min.js"></script>
        @stack('scripts')
    </body>
</html>
