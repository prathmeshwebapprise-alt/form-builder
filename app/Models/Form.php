<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    public const DOMAINS = [
        'Domain A',
        'Domain B',
    ];

    protected $fillable = [
        'name',
        'domain',
        'schema',
    ];

    protected function casts(): array
    {
        return [
            'schema' => 'array',
        ];
    }

    public function sortedSchema(): array
    {
        return $this->sortSchema($this->schema ?? []);
    }

    public function exportViewName(): string
    {
        return 'exports.forms.form_'.$this->id;
    }

    public function exportFilePath(): string
    {
        return resource_path('views/exports/forms/form_'.$this->id.'.blade.php');
    }

    private function sortSchema(array $schema): array
    {
        usort($schema, fn (array $left, array $right) => ($left['priority'] ?? PHP_INT_MAX) <=> ($right['priority'] ?? PHP_INT_MAX));

        return array_values($schema);
    }

    protected static function booted(): void
    {
        static::saving(function (Form $form): void {
            $form->schema = $form->sortSchema($form->schema ?? []);
        });
    }
}
