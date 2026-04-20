@extends('layouts.app', ['title' => $pageTitle])

@push('styles')
    <style>
        .builder-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(320px, 0.95fr);
            gap: 22px;
            align-items: start;
        }

        .builder-panel {
            padding: 24px;
        }

        .builder-list {
            display: grid;
            gap: 12px;
            margin-top: 20px;
        }

        .builder-item {
            border: 1px solid var(--line);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.84);
            padding: 16px;
            cursor: grab;
            transition: border-color 180ms ease, transform 180ms ease;
        }

        .builder-item.active {
            border-color: var(--accent);
            transform: translateY(-1px);
        }

        .builder-item-head {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            align-items: flex-start;
        }

        .builder-item p {
            margin: 0;
        }

        .builder-type {
            color: var(--muted);
            font-size: 0.94rem;
        }

        .drag-placeholder {
            border: 1px dashed var(--line-strong);
            background: rgba(243, 212, 196, 0.38);
            min-height: 92px;
            border-radius: 20px;
        }

        .field-settings {
            display: grid;
            gap: 14px;
        }

        .preview-pane {
            margin-top: 24px;
            padding-top: 22px;
            border-top: 1px solid var(--line);
        }

        .preview-canvas {
            display: grid;
            gap: 14px;
            padding: 22px;
            border: 1px solid var(--line);
            border-radius: 24px;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.9), rgba(250, 245, 238, 0.95)),
                repeating-linear-gradient(135deg, rgba(184, 92, 56, 0.03), rgba(184, 92, 56, 0.03) 10px, transparent 10px, transparent 20px);
        }

        .preview-block {
            display: grid;
            gap: 8px;
        }

        .preview-options {
            display: grid;
            gap: 8px;
        }

        .preview-option {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 12px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.84);
        }

        .schema-box {
            margin-top: 20px;
            padding: 16px;
            border-radius: 18px;
            background: #1f221f;
            color: #eef5e9;
            overflow: auto;
            max-height: 260px;
        }

        .meta-readout {
            padding: 12px 14px;
            border-radius: 14px;
            background: rgba(243, 212, 196, 0.42);
            border: 1px solid rgba(184, 159, 127, 0.5);
        }

        @media (max-width: 1024px) {
            .builder-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    <form method="post" action="{{ $form->exists ? route('forms.update', $form) : route('forms.store') }}">
        @csrf
        @if ($form->exists)
            @method('PUT')
        @endif

        <div class="builder-grid">
            <section class="panel builder-panel">
                <div style="display: flex; justify-content: space-between; gap: 14px; align-items: flex-start; flex-wrap: wrap;">
                    <div>
                        <p class="chip">{{ $form->exists ? 'Editing existing form' : 'New schema draft' }}</p>
                        <h2 style="margin: 14px 0 6px; font-size: clamp(1.8rem, 3vw, 2.5rem);">{{ $pageTitle }}</h2>
                        <p style="margin: 0; color: var(--muted);">Drag fields to reorder them. Priority updates instantly and is persisted in JSON.</p>
                    </div>

                    @if ($form->exists)
                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <a href="{{ route('forms.show', $form) }}" class="btn btn-ghost">Preview</a>
                            <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
                        </div>
                    @endif
                </div>

                <div class="grid-two" style="margin-top: 22px;">
                    <div class="field">
                        <label for="name">Form Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $form->name) }}" required>
                    </div>

                    <div class="field">
                        <label for="domain">Domain</label>
                        <select id="domain" name="domain" required>
                            @foreach ($domains as $domain)
                                <option value="{{ $domain }}" @selected(old('domain', $form->domain) === $domain)>{{ $domain }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <input type="hidden" name="schema_payload" id="schema_payload" value="{{ $initialSchema }}">

                <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 22px;">
                    <button type="button" id="add-field" class="btn btn-primary">Add Field</button>
                    <button type="submit" class="btn btn-ghost">{{ $submitLabel }}</button>
                </div>

                <div id="builder-list" class="builder-list"></div>

                <div class="schema-box">
                    <pre id="schema-preview" class="mono" style="margin: 0;"></pre>
                </div>
            </section>

            <section class="panel builder-panel">
                <div style="display: flex; justify-content: space-between; gap: 10px; align-items: center; flex-wrap: wrap;">
                    <div>
                        <p class="chip">Field settings</p>
                        <h3 style="margin: 12px 0 6px; font-size: 1.65rem;">Selected Field</h3>
                    </div>
                    <button type="button" id="remove-field" class="btn btn-danger hidden">Remove</button>
                </div>

                <div id="empty-settings" class="empty-state" style="padding: 28px 12px;">
                    <p style="margin: 0 0 10px; color: var(--text);">No field selected.</p>
                    <p style="margin: 0;">Add a field or click one from the list to edit its settings.</p>
                </div>

                <div id="field-settings" class="field-settings hidden">
                    <div class="field">
                        <label for="setting_name">Field Name</label>
                        <input id="setting_name" type="text">
                        <p class="helper">Snake case only, for example <span class="mono">first_name</span>.</p>
                    </div>

                    <div class="field">
                        <label for="setting_label">Field Label</label>
                        <input id="setting_label" type="text">
                    </div>

                    <div class="grid-two">
                        <div class="field">
                            <label for="setting_type">Field Type</label>
                            <select id="setting_type">
                                <option value="text">Text</option>
                                <option value="textarea">Textarea</option>
                                <option value="select">Select</option>
                                <option value="checkbox">Checkbox</option>
                                <option value="radio">Radio</option>
                                <option value="number">Number</option>
                                <option value="email">Email</option>
                            </select>
                        </div>

                        <div class="field">
                            <label for="setting_priority">Priority</label>
                            <input id="setting_priority" type="number" min="1">
                        </div>
                    </div>

                    <div class="field">
                        <label for="setting_value">Default Value</label>
                        <input id="setting_value" type="text">
                    </div>

                    <div class="field hidden" id="options_wrap">
                        <label for="setting_options">Options</label>
                        <textarea id="setting_options" placeholder="admin, user"></textarea>
                        <p class="helper">Comma separated. Used for select, checkbox, and radio fields.</p>
                    </div>

                    <div class="meta-readout">
                        <p style="margin: 0 0 8px; font-weight: 700;">Generated selectors</p>
                        <p class="mono" style="margin: 0 0 6px;">class: <span id="setting_class"></span></p>
                        <p class="mono" style="margin: 0;">id: <span id="setting_id"></span></p>
                    </div>

                    <div style="padding: 16px; border: 1px solid var(--line); border-radius: 18px; background: rgba(255,255,255,0.72);">
                        <p style="margin: 0 0 12px; font-weight: 700;">Conditional logic</p>
                        <div class="field">
                            <label for="condition_field">When field</label>
                            <select id="condition_field"></select>
                        </div>

                        <div class="grid-two">
                            <div class="field">
                                <label for="condition_operator">Operator</label>
                                <select id="condition_operator">
                                    <option value="equals">equals</option>
                                </select>
                            </div>

                            <div class="field">
                                <label for="condition_action">Action</label>
                                <select id="condition_action">
                                    <option value="show">Show this field</option>
                                    <option value="hide">Hide this field</option>
                                </select>
                            </div>
                        </div>

                        <div class="field">
                            <label for="condition_value">Comparison Value</label>
                            <input id="condition_value" type="text" placeholder="admin">
                        </div>

                        <button type="button" id="clear-condition" class="btn btn-ghost">Clear Condition</button>
                    </div>
                </div>

                <div class="preview-pane">
                    <p class="chip">Live preview</p>
                    <h3 style="margin: 12px 0 6px; font-size: 1.65rem;">Rendered Form</h3>
                    <p style="margin: 0 0 18px; color: var(--muted);">This preview re-renders every time the schema changes and respects conditional visibility.</p>
                    <div id="preview-canvas" class="preview-canvas"></div>
                </div>
            </section>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        const blankField = () => ({
            name: '',
            label: 'Untitled Field',
            type: 'text',
            value: '',
            class: '',
            id: '',
            priority: 1,
            options: null,
            conditions: null,
        });

        let schema = [];
        let activeIndex = null;

        function slugifySnakeCase(value) {
            return value
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '_')
                .replace(/^_+|_+$/g, '')
                .replace(/_{2,}/g, '_');
        }

        function normalizeField(field, index) {
            const name = slugifySnakeCase(field.name || field.label || 'field_' + (index + 1));
            const type = field.type || 'text';
            const options = ['select', 'checkbox', 'radio'].includes(type)
                ? (Array.isArray(field.options) ? field.options : String(field.options || '')
                    .split(',')
                    .map(item => item.trim())
                    .filter(Boolean))
                : null;
            const condition = field.conditions && field.conditions.field && field.conditions.value !== ''
                ? {
                    field: slugifySnakeCase(field.conditions.field),
                    operator: field.conditions.operator || 'equals',
                    value: String(field.conditions.value),
                    action: field.conditions.action || 'show',
                }
                : null;

            return {
                name,
                label: field.label || name.replace(/_/g, ' ').replace(/\b\w/g, char => char.toUpperCase()),
                type,
                value: field.value || '',
                class: `fb-${type}-${name}`,
                id: `fb_${name}`,
                priority: index + 1,
                options,
                conditions: condition,
            };
        }

        function normalizeSchemaLocal() {
            schema = schema.map((field, index) => normalizeField(field, index));
        }

        function syncPayload() {
            normalizeSchemaLocal();
            $('#schema_payload').val(JSON.stringify(schema));
            $('#schema-preview').text(JSON.stringify(schema, null, 2));
        }

        function renderBuilderList() {
            const $list = $('#builder-list');
            $list.empty();

            if (!schema.length) {
                $list.append('<div class="empty-state" style="padding: 30px 16px; border: 1px dashed var(--line); border-radius: 22px;">Add your first field to start building.</div>');
                return;
            }

            schema.forEach((field, index) => {
                const conditionText = field.conditions
                    ? `IF ${field.conditions.field} == ${field.conditions.value} THEN ${field.conditions.action}`
                    : 'No conditional logic';
                const item = `
                    <article class="builder-item ${activeIndex === index ? 'active' : ''}" data-index="${index}">
                        <div class="builder-item-head">
                            <div>
                                <p style="font-weight: 700; margin-bottom: 6px;">${field.label}</p>
                                <p class="builder-type mono">${field.name}</p>
                            </div>
                            <span class="chip">#${field.priority}</span>
                        </div>
                        <p class="builder-type" style="margin-top: 10px;">${field.type} field</p>
                        <p class="builder-type" style="margin-top: 6px;">${conditionText}</p>
                    </article>
                `;

                $list.append(item);
            });
        }

        function updateConditionOptions() {
            const $select = $('#condition_field');
            const currentName = activeIndex !== null ? schema[activeIndex].name : null;
            const previous = $select.val();
            $select.empty();
            $select.append('<option value="">No condition</option>');

            schema.forEach((field, index) => {
                if (index === activeIndex || field.name === currentName) {
                    return;
                }

                $select.append(`<option value="${field.name}">${field.label} (${field.name})</option>`);
            });

            if ($select.find(`option[value="${previous}"]`).length) {
                $select.val(previous);
            }
        }

        function renderSettings() {
            const hasSelection = activeIndex !== null && schema[activeIndex];
            $('#empty-settings').toggleClass('hidden', hasSelection);
            $('#field-settings').toggleClass('hidden', !hasSelection);
            $('#remove-field').toggleClass('hidden', !hasSelection);

            if (!hasSelection) {
                return;
            }

            const field = schema[activeIndex];
            $('#setting_name').val(field.name);
            $('#setting_label').val(field.label);
            $('#setting_type').val(field.type);
            $('#setting_value').val(field.value);
            $('#setting_priority').val(field.priority);
            $('#setting_options').val((field.options || []).join(', '));
            $('#setting_class').text(field.class);
            $('#setting_id').text(field.id);
            $('#options_wrap').toggleClass('hidden', !['select', 'checkbox', 'radio'].includes(field.type));

            updateConditionOptions();

            $('#condition_field').val(field.conditions?.field || '');
            $('#condition_operator').val(field.conditions?.operator || 'equals');
            $('#condition_action').val(field.conditions?.action || 'show');
            $('#condition_value').val(field.conditions?.value || '');
        }

        function evaluateCondition(condition) {
            if (!condition) {
                return true;
            }

            const source = schema.find(field => field.name === condition.field);

            if (!source) {
                return condition.action === 'hide';
            }

            return String(source.value || '') === String(condition.value);
        }

        function renderPreview() {
            const $canvas = $('#preview-canvas');
            $canvas.empty();

            if (!schema.length) {
                $canvas.append('<p style="margin: 0; color: var(--muted);">Your live preview will appear here.</p>');
                return;
            }

            schema.forEach(field => {
                const visible = field.conditions
                    ? (field.conditions.action === 'show' ? evaluateCondition(field.conditions) : !evaluateCondition(field.conditions))
                    : true;
                const hiddenClass = visible ? '' : ' hidden';
                let control = '';

                if (field.type === 'textarea') {
                    control = `<textarea class="${field.class}" id="${field.id}">${field.value || ''}</textarea>`;
                } else if (field.type === 'select') {
                    const options = (field.options || []).map(option => `<option value="${option}">${option}</option>`).join('');
                    control = `<select class="${field.class}" id="${field.id}"><option value="">Select an option</option>${options}</select>`;
                } else if (field.type === 'radio' || field.type === 'checkbox') {
                    const options = (field.options || []).map(option => `
                        <label class="preview-option">
                            <input type="${field.type}" name="${field.type === 'checkbox' ? field.name + '[]' : field.name}" value="${option}">
                            <span>${option}</span>
                        </label>
                    `).join('');
                    control = `<div class="preview-options">${options}</div>`;
                } else {
                    control = `<input class="${field.class}" id="${field.id}" type="${field.type}" value="${field.value || ''}">`;
                }

                $canvas.append(`
                    <div class="preview-block${hiddenClass}">
                        <label for="${field.id}" style="font-weight:700;">${field.label}</label>
                        ${control}
                    </div>
                `);
            });
        }

        function syncAll() {
            syncPayload();
            renderBuilderList();
            renderSettings();
            renderPreview();
        }

        function setActive(index) {
            activeIndex = index;
            renderBuilderList();
            renderSettings();
        }

        function bindSettings() {
            $('#setting_name').on('input', function () {
                if (activeIndex === null) {
                    return;
                }

                schema[activeIndex].name = slugifySnakeCase($(this).val());
                syncAll();
            });

            $('#setting_label').on('input', function () {
                if (activeIndex === null) {
                    return;
                }

                schema[activeIndex].label = $(this).val();
                syncAll();
            });

            $('#setting_type').on('change', function () {
                if (activeIndex === null) {
                    return;
                }

                schema[activeIndex].type = $(this).val();
                if (!['select', 'checkbox', 'radio'].includes(schema[activeIndex].type)) {
                    schema[activeIndex].options = null;
                } else if (!Array.isArray(schema[activeIndex].options)) {
                    schema[activeIndex].options = ['option_one', 'option_two'];
                }
                syncAll();
            });

            $('#setting_value').on('input', function () {
                if (activeIndex === null) {
                    return;
                }

                schema[activeIndex].value = $(this).val();
                syncAll();
            });

            $('#setting_priority').on('change input', function () {
                if (activeIndex === null) {
                    return;
                }

                const nextPriority = Math.max(1, parseInt($(this).val() || '1', 10));
                const [field] = schema.splice(activeIndex, 1);
                schema.splice(Math.min(nextPriority - 1, schema.length), 0, field);
                activeIndex = schema.indexOf(field);
                syncAll();
            });

            $('#setting_options').on('input', function () {
                if (activeIndex === null) {
                    return;
                }

                schema[activeIndex].options = $(this).val().split(',').map(item => item.trim()).filter(Boolean);
                syncAll();
            });

            $('#condition_field, #condition_operator, #condition_action, #condition_value').on('change input', function () {
                if (activeIndex === null) {
                    return;
                }

                const field = $('#condition_field').val();
                const value = $('#condition_value').val();

                schema[activeIndex].conditions = field && value !== ''
                    ? {
                        field,
                        operator: $('#condition_operator').val(),
                        value,
                        action: $('#condition_action').val(),
                    }
                    : null;
                syncAll();
            });

            $('#clear-condition').on('click', function () {
                if (activeIndex === null) {
                    return;
                }

                schema[activeIndex].conditions = null;
                syncAll();
            });

            $('#remove-field').on('click', function () {
                if (activeIndex === null) {
                    return;
                }

                schema.splice(activeIndex, 1);
                activeIndex = schema.length ? Math.max(0, activeIndex - 1) : null;
                syncAll();
            });
        }

        $(function () {
            try {
                const parsed = JSON.parse($('#schema_payload').val() || '[]');
                schema = Array.isArray(parsed) ? parsed : [];
            } catch (error) {
                schema = [];
            }

            normalizeSchemaLocal();
            syncAll();

            $('#add-field').on('click', function () {
                schema.push(blankField());
                activeIndex = schema.length - 1;
                syncAll();
            });

            $('#builder-list').on('click', '.builder-item', function () {
                setActive(parseInt($(this).data('index'), 10));
            });

            $('#builder-list').sortable({
                placeholder: 'drag-placeholder',
                tolerance: 'pointer',
                update: function () {
                    const ordered = [];
                    $('#builder-list .builder-item').each(function () {
                        ordered.push(schema[$(this).data('index')]);
                    });
                    schema = ordered;
                    if (activeIndex !== null) {
                        const activeName = $('#setting_name').val();
                        activeIndex = schema.findIndex(field => field.name === slugifySnakeCase(activeName));
                    }
                    syncAll();
                }
            });

            bindSettings();
        });
    </script>
@endpush
