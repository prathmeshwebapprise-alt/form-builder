<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Support\FormSchema;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class FormController extends Controller
{
    public function index(): View
    {
        return view('forms.index', [
            'forms' => Form::query()->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('forms.editor', [
            'form' => new Form([
                'domain' => Form::DOMAINS[0],
                'schema' => [],
            ]),
            'domains' => Form::DOMAINS,
            'initialSchema' => old('schema_payload', json_encode([], JSON_PRETTY_PRINT)),
            'pageTitle' => 'Create Form',
            'submitLabel' => 'Create Form',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $schema = $this->normalizeSchema($validated['schema_payload']);

        $form = Form::query()->create([
            'name' => $validated['name'],
            'domain' => $validated['domain'],
            'schema' => $schema,
        ]);

        return redirect()
            ->route('forms.edit', $form)
            ->with('status', 'Form created successfully.');
    }

    public function show(Form $form): View
    {
        return view('forms.alken', [
            'form' => $form,
            'schema' => $form->sortedSchema(),
        ]);
        // return view('forms.show', [
        //     'form' => $form,
        //     'schema' => $form->sortedSchema(),
        // ]);
    }

    public function edit(Form $form): View
    {
        return view('forms.editor', [
            'form' => $form,
            'domains' => Form::DOMAINS,
            'initialSchema' => old('schema_payload', json_encode($form->sortedSchema(), JSON_PRETTY_PRINT)),
            'pageTitle' => 'Edit Form',
            'submitLabel' => 'Save Changes',
        ]);
    }

    public function update(Request $request, Form $form): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $schema = $this->normalizeSchema($validated['schema_payload']);

        $form->update([
            'name' => $validated['name'],
            'domain' => $validated['domain'],
            'schema' => $schema,
        ]);

        return redirect()
            ->route('forms.edit', $form)
            ->with('status', 'Form updated successfully.');
    }

    public function destroy(Form $form): RedirectResponse
    {
        File::delete($form->exportFilePath());
        $form->delete();

        return redirect()
            ->route('forms.index')
            ->with('status', 'Form deleted successfully.');
    }

    public function export(Form $form): RedirectResponse
    {
        File::ensureDirectoryExists(dirname($form->exportFilePath()));
        File::put($form->exportFilePath(), $this->buildExportBlade($form));

        return redirect()
            ->route('forms.edit', $form)
            ->with('status', 'Blade export generated at '.$form->exportFilePath());
    }

    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'domain' => ['required', Rule::in(Form::DOMAINS)],
            'schema_payload' => ['required', 'json'],
        ]);
    }

    /**
     * @throws ValidationException
     */
    private function normalizeSchema(string $schemaPayload): array
    {
        $decoded = json_decode($schemaPayload, true);

        if (! is_array($decoded)) {
            throw ValidationException::withMessages([
                'schema_payload' => 'Schema must decode to an array of fields.',
            ]);
        }

        try {
            return FormSchema::normalize($decoded);
        } catch (\InvalidArgumentException $exception) {
            throw ValidationException::withMessages([
                'schema_payload' => $exception->getMessage(),
            ]);
        }
    }

    private function buildExportBlade(Form $form): string
    {
        $schema = $form->sortedSchema();
        $fieldsMarkup = collect($schema)->map(fn (array $field) => $this->renderExportField($field))->implode("\n");
        $conditions = collect($schema)
            ->filter(fn (array $field) => ! empty($field['conditions']))
            ->map(function (array $field): array {
                return [
                    'target' => $field['name'],
                    'source' => $field['conditions']['field'],
                    'operator' => $field['conditions']['operator'],
                    'value' => $field['conditions']['value'],
                    'action' => $field['conditions']['action'],
                ];
            })
            ->values()
            ->all();

        $conditionsJson = json_encode($conditions, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $formTitle = e($form->name);
        $domain = e($form->domain);

        return <<<BLADE
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$formTitle}</title>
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
            <p class="fb-kicker">{$domain}</p>
            <h1>{$formTitle}</h1>
            <p>Generated from the Form Builder export.</p>
        </header>

        <form class="fb-form" method="post" action="#">
            {$fieldsMarkup}

            <div class="fb-actions">
                <button type="submit" class="fb-submit">Submit</button>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        const fbConditions = {$conditionsJson};

        function fbGetValue(\$field) {
            if (!\$field.length) {
                return '';
            }

            const type = \$field.first().attr('type');

            if (type === 'checkbox') {
                return \$field.filter(':checked').map(function () {
                    return this.value;
                }).get();
            }

            if (type === 'radio') {
                return \$field.filter(':checked').val() || '';
            }

            return \$field.val();
        }

        function fbEvaluateCondition(rule) {
            const \$source = $('[name="' + rule.source + '"], [name="' + rule.source + '[]"]');
            const current = fbGetValue(\$source);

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
                const \$target = $('[data-field-block="' + rule.target + '"]');
                const matched = fbEvaluateCondition(rule);
                const shouldShow = rule.action === 'show' ? matched : !matched;

                \$target.toggleClass('fb-hidden', !shouldShow);
            });
        }

        $(function () {
            $(document).on('change input', 'input, select, textarea', fbApplyConditions);
            fbApplyConditions();
        });
    </script>
</body>
</html>
BLADE;
    }

    private function renderExportField(array $field): string
    {
        $label = e($field['label']);
        $name = e($field['name']);
        $id = e($field['id']);
        $class = e($field['class']);
        $value = e((string) ($field['value'] ?? ''));
        $requiredWrapper = 'data-field-block="'.$name.'" class="fb-row'.($field['conditions'] ? ' fb-hidden' : '').'"';

        return match ($field['type']) {
            'textarea' => <<<HTML
<div {$requiredWrapper}>
    <label for="{$id}">{$label}</label>
    <textarea id="{$id}" name="{$name}" class="{$class}" rows="4">{$value}</textarea>
</div>
HTML,
            'select' => $this->renderExportSelect($field, $requiredWrapper, $label, $name, $id, $class, $value),
            'radio' => $this->renderExportChoices($field, $requiredWrapper, $label, $name, $class, 'radio'),
            'checkbox' => $this->renderExportChoices($field, $requiredWrapper, $label, $name, $class, 'checkbox'),
            default => <<<HTML
<div {$requiredWrapper}>
    <label for="{$id}">{$label}</label>
    <input id="{$id}" name="{$name}" type="{$field['type']}" value="{$value}" class="{$class}">
</div>
HTML,
        };
    }

    private function renderExportSelect(array $field, string $wrapper, string $label, string $name, string $id, string $class, string $value): string
    {
        $options = collect($field['options'] ?? [])
            ->map(function (string $option) use ($value): string {
                $escaped = e($option);
                $selected = $option === $value ? ' selected' : '';

                return '<option value="'.$escaped.'"'.$selected.'>'.$escaped.'</option>';
            })
            ->implode("\n");

        return <<<HTML
<div {$wrapper}>
    <label for="{$id}">{$label}</label>
    <select id="{$id}" name="{$name}" class="{$class}">
        <option value="">Select an option</option>
        {$options}
    </select>
</div>
HTML;
    }

    private function renderExportChoices(array $field, string $wrapper, string $label, string $name, string $class, string $type): string
    {
        $options = collect($field['options'] ?? [$field['label']])
            ->map(function (string $option, int $index) use ($name, $class, $type): string {
                $escaped = e($option);
                $inputId = e('fb_'.$name.'_'.$index);
                $nameAttribute = $type === 'checkbox' ? $name.'[]' : $name;

                return <<<HTML
<label class="fb-choice" for="{$inputId}">
    <input id="{$inputId}" type="{$type}" name="{$nameAttribute}" value="{$escaped}" class="{$class}">
    <span>{$escaped}</span>
</label>
HTML;
            })
            ->implode("\n");

        return <<<HTML
<div {$wrapper}>
    <label>{$label}</label>
    <div class="fb-choice-group">
        {$options}
    </div>
</div>
HTML;
    }
}
