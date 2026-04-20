<?php

namespace App\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class FormSchema
{
    public const FIELD_TYPES = [
        'text',
        'textarea',
        'select',
        'checkbox',
        'radio',
        'number',
        'email',
    ];

    public static function normalize(array $fields): array
    {
        $normalized = [];
        $seenNames = [];

        foreach (array_values($fields) as $index => $field) {
            if (! is_array($field)) {
                throw new \InvalidArgumentException('Each field entry must be an object-like structure.');
            }

            $name = Str::snake((string) Arr::get($field, 'name', ''));

            if ($name === '') {
                throw new \InvalidArgumentException('Every field requires a snake_case name.');
            }

            if ($name !== (string) Arr::get($field, 'name', '')) {
                throw new \InvalidArgumentException("Field [{$name}] must already be provided in snake_case.");
            }

            if (in_array($name, $seenNames, true)) {
                throw new \InvalidArgumentException("Field name [{$name}] must be unique inside the form.");
            }

            $seenNames[] = $name;

            $type = (string) Arr::get($field, 'type', 'text');

            if (! in_array($type, self::FIELD_TYPES, true)) {
                throw new \InvalidArgumentException("Field [{$name}] has an unsupported type [{$type}].");
            }

            $priority = (int) Arr::get($field, 'priority', $index + 1);
            $options = collect(Arr::wrap(Arr::get($field, 'options', [])))
                ->map(fn ($option) => trim((string) $option))
                ->filter()
                ->values()
                ->all();

            if (in_array($type, ['select', 'checkbox', 'radio'], true) && $options === []) {
                throw new \InvalidArgumentException("Field [{$name}] requires at least one option.");
            }

            $conditions = self::normalizeConditions(Arr::get($field, 'conditions'));

            $normalized[] = [
                'name' => $name,
                'label' => trim((string) Arr::get($field, 'label', Str::headline($name))),
                'type' => $type,
                'value' => (string) Arr::get($field, 'value', ''),
                'class' => 'fb-'.$type.'-'.$name,
                'id' => 'fb_'.$name,
                'priority' => $priority,
                'options' => $options === [] ? null : $options,
                'conditions' => $conditions,
            ];
        }

        usort($normalized, fn (array $left, array $right) => $left['priority'] <=> $right['priority']);

        $normalized = collect($normalized)
            ->values()
            ->map(function (array $field, int $index): array {
                $field['priority'] = $index + 1;

                return $field;
            })
            ->all();

        foreach ($normalized as $field) {
            if (! $field['conditions']) {
                continue;
            }

            if (! in_array($field['conditions']['field'], $seenNames, true)) {
                throw new \InvalidArgumentException("Conditional field [{$field['conditions']['field']}] must exist in the same schema.");
            }

            if ($field['conditions']['field'] === $field['name']) {
                throw new \InvalidArgumentException("Field [{$field['name']}] cannot depend on itself.");
            }
        }

        return $normalized;
    }

    private static function normalizeConditions(mixed $conditions): ?array
    {
        if (! is_array($conditions) || $conditions === []) {
            return null;
        }

        $field = Str::snake((string) ($conditions['field'] ?? ''));
        $operator = (string) ($conditions['operator'] ?? 'equals');
        $action = (string) ($conditions['action'] ?? 'show');
        $value = (string) ($conditions['value'] ?? '');

        if ($field === '' || $value === '') {
            return null;
        }

        if ($operator !== 'equals') {
            throw new \InvalidArgumentException('Only the equals conditional operator is supported.');
        }

        if (! in_array($action, ['show', 'hide'], true)) {
            throw new \InvalidArgumentException('Conditional action must be either show or hide.');
        }

        return [
            'field' => $field,
            'operator' => $operator,
            'value' => $value,
            'action' => $action,
        ];
    }
}
