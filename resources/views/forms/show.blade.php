@extends('layouts.app', ['title' => $form->name])

@push('styles')
    <style>
        .preview-shell {
            padding: 28px;
        }

        .preview-card {
            max-width: 780px;
            margin: 0 auto;
            border-radius: 28px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.76);
            overflow: hidden;
        }

        .preview-header {
            padding: 26px 28px 20px;
            border-bottom: 1px solid var(--line);
            background: linear-gradient(135deg, rgba(184, 92, 56, 0.18), rgba(255, 255, 255, 0));
        }

        .preview-form {
            padding: 28px;
        }

        .preview-field {
            margin-bottom: 18px;
        }

        .preview-choice-group {
            display: grid;
            gap: 10px;
        }

        .preview-choice {
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 12px 14px;
            background: rgba(255, 255, 255, 0.88);
        }
    </style>
@endpush

@section('content')
    <section class="panel preview-shell">
        <div style="display: flex; justify-content: space-between; gap: 16px; flex-wrap: wrap; align-items: center; margin-bottom: 18px;">
            <div>
                <p class="chip">{{ $form->domain }}</p>
                <h2 style="margin: 12px 0 6px; font-size: clamp(1.8rem, 3vw, 2.4rem);">{{ $form->name }}</h2>
                <p style="margin: 0; color: var(--muted);">Runtime preview rendered from the stored JSON schema.</p>
            </div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="{{ route('forms.edit', $form) }}" class="btn btn-primary">Edit Builder</a>
                <form method="post" action="{{ route('forms.export', $form) }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost">Export Blade</button>
                </form>
            </div>
        </div>

        <div class="preview-card">
            <div class="preview-header">
                <p class="chip">{{ $form->domain }}</p>
                <h3 style="margin: 14px 0 0; font-size: 2rem;">{{ $form->name }}</h3>
            </div>

            <form class="preview-form" method="post" action="#">
                @foreach ($schema as $field)
                    <div
                        class="preview-field{{ $field['conditions'] ? ' hidden' : '' }}"
                        data-preview-field="{{ $field['name'] }}"
                        data-conditions='@json($field['conditions'])'
                    >
                        <label for="{{ $field['id'] }}">{{ $field['label'] }}</label>

                        @if ($field['type'] === 'textarea')
                            <textarea id="{{ $field['id'] }}" name="{{ $field['name'] }}" class="{{ $field['class'] }}">{{ $field['value'] }}</textarea>
                        @elseif ($field['type'] === 'select')
                            <select id="{{ $field['id'] }}" name="{{ $field['name'] }}" class="{{ $field['class'] }}">
                                <option value="">Select an option</option>
                                @foreach ($field['options'] ?? [] as $option)
                                    <option value="{{ $option }}">{{ $option }}</option>
                                @endforeach
                            </select>
                        @elseif ($field['type'] === 'radio' || $field['type'] === 'checkbox')
                            <div class="preview-choice-group">
                                @foreach ($field['options'] ?? [] as $option)
                                    <label class="preview-choice" for="{{ $field['id'] }}_{{ $loop->index }}">
                                        <input
                                            id="{{ $field['id'] }}_{{ $loop->index }}"
                                            type="{{ $field['type'] }}"
                                            name="{{ $field['type'] === 'checkbox' ? $field['name'].'[]' : $field['name'] }}"
                                            value="{{ $option }}"
                                            class="{{ $field['class'] }}"
                                        >
                                        <span>{{ $option }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <input
                                id="{{ $field['id'] }}"
                                type="{{ $field['type'] }}"
                                name="{{ $field['name'] }}"
                                value="{{ $field['value'] }}"
                                class="{{ $field['class'] }}"
                            >
                        @endif
                    </div>
                @endforeach

                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function previewValue($field) {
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

        function applyPreviewConditions() {
            $('[data-preview-field]').each(function () {
                const $block = $(this);
                const condition = $block.data('conditions');

                if (!condition) {
                    $block.removeClass('hidden');
                    return;
                }

                const $source = $('[name="' + condition.field + '"], [name="' + condition.field + '[]"]');
                const current = previewValue($source);
                const matches = Array.isArray(current)
                    ? current.includes(condition.value)
                    : String(current) === String(condition.value);
                const visible = condition.action === 'show' ? matches : !matches;

                $block.toggleClass('hidden', !visible);
            });
        }

        $(function () {
            $(document).on('change input', '.preview-form input, .preview-form select, .preview-form textarea', applyPreviewConditions);
            applyPreviewConditions();
        });
    </script>
@endpush
