<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employee Access Request</title>
    <style>
        :root {
            color-scheme: light;
            --page-bg: #f4f1ea;
            --panel-bg: #fffdf8;
            --line: #d8cfbf;
            --ink: #1e1f1b;
            --muted: #6a6e62;
            --accent: #c06c3f;
            --accent-soft: #f3d9c7;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            background:
                radial-gradient(circle at top right, rgba(192, 108, 63, 0.12), transparent 32%),
                linear-gradient(180deg, #faf7f1 0%, var(--page-bg) 100%);
            color: var(--ink);
            padding: 32px 16px;
        }

        .fb-shell {
            max-width: 840px;
            margin: 0 auto;
            background: var(--panel-bg);
            border: 1px solid var(--line);
            border-radius: 24px;
            box-shadow: 0 25px 60px rgba(53, 42, 30, 0.12);
            overflow: hidden;
        }

        .fb-header {
            padding: 28px 32px 20px;
            border-bottom: 1px solid var(--line);
            background: linear-gradient(135deg, rgba(192, 108, 63, 0.16), rgba(255, 255, 255, 0));
        }

        .fb-kicker {
            margin: 0 0 10px;
            font-size: 12px;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .fb-header h1 {
            margin: 0 0 8px;
            font-size: clamp(2rem, 4vw, 3rem);
        }

        .fb-header p {
            margin: 0;
            color: var(--muted);
        }

        .fb-form {
            padding: 28px 32px 32px;
        }

        .fb-row {
            margin-bottom: 18px;
        }

        .fb-row label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .fb-row input[type="text"],
        .fb-row input[type="email"],
        .fb-row input[type="number"],
        .fb-row textarea,
        .fb-row select {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 12px 14px;
            font: inherit;
            background: #fff;
        }

        .fb-choice-group {
            display: grid;
            gap: 10px;
        }

        .fb-choice {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: #fff;
        }

        .fb-actions {
            margin-top: 28px;
        }

        .fb-submit {
            border: 0;
            border-radius: 999px;
            padding: 12px 20px;
            font: inherit;
            font-weight: 700;
            background: var(--accent);
            color: #fff;
            cursor: pointer;
        }

        .fb-hidden {
            display: none;
        }

        @media (max-width: 640px) {
            .fb-header, .fb-form {
                padding: 22px 18px;
            }
        }
    </style>
</head>
<body>
    <div class="fb-shell">
        <header class="fb-header">
            <p class="fb-kicker">Domain A</p>
            <h1>Employee Access Request</h1>
            <p>Generated from the Form Builder export.</p>
        </header>

        <form class="fb-form" method="post" action="#">
            <div data-field-block="first_name" class="fb-row">
    <label for="fb_first_name">First Name</label>
    <input id="fb_first_name" name="first_name" type="text" value="" class="fb-text-first_name">
</div>
<div data-field-block="user_type" class="fb-row">
    <label for="fb_user_type">User Type</label>
    <select id="fb_user_type" name="user_type" class="fb-select-user_type">
        <option value="">Select an option</option>
        <option value="admin">admin</option>
<option value="user">user</option>
    </select>
</div>
<div data-field-block="admin_code" class="fb-row fb-hidden">
    <label for="fb_admin_code">Admin Code</label>
    <input id="fb_admin_code" name="admin_code" type="text" value="" class="fb-text-admin_code">
</div>

            <div class="fb-actions">
                <button type="submit" class="fb-submit">Submit</button>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        const fbConditions = [
    {
        "target": "admin_code",
        "source": "user_type",
        "operator": "equals",
        "value": "admin",
        "action": "show"
    }
];

        function fbGetValue($field) {
            if (!$field.length) {
                return '';
            }

            const type = $field.first().attr('type');

            if (type === 'checkbox') {
                return $field.filter(':checked').map(function () {
                    return this.value;
                }).get();
            }

            if (type === 'radio') {
                return $field.filter(':checked').val() || '';
            }

            return $field.val();
        }

        function fbEvaluateCondition(rule) {
            const $source = $('[name="' + rule.source + '"], [name="' + rule.source + '[]"]');
            const current = fbGetValue($source);

            if (rule.operator === 'equals') {
                if (Array.isArray(current)) {
                    return current.includes(rule.value);
                }

                return String(current) === String(rule.value);
            }

            return false;
        }

        function fbApplyConditions() {
            fbConditions.forEach(function (rule) {
                const $target = $('[data-field-block="' + rule.target + '"]');
                const matched = fbEvaluateCondition(rule);
                const shouldShow = rule.action === 'show' ? matched : !matched;

                $target.toggleClass('fb-hidden', !shouldShow);
            });
        }

        $(function () {
            $(document).on('change input', 'input, select, textarea', fbApplyConditions);
            fbApplyConditions();
        });
    </script>
</body>
</html>