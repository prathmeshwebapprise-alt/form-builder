<?php

namespace Tests\Feature;

use App\Models\Form;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormBuilderTest extends TestCase
{
    use RefreshDatabase;

    public function test_forms_index_is_accessible(): void
    {
        $response = $this->get('/forms');

        $response->assertOk();
        $response->assertSee('Dynamic Form Builder');
    }

    public function test_form_schema_is_normalized_and_sorted_when_stored(): void
    {
        $response = $this->post('/forms', [
            'name' => 'Access Intake',
            'domain' => 'Domain B',
            'schema_payload' => json_encode([
                [
                    'name' => 'admin_code',
                    'label' => 'Admin Code',
                    'type' => 'text',
                    'value' => '',
                    'priority' => 3,
                    'conditions' => [
                        'field' => 'user_type',
                        'operator' => 'equals',
                        'value' => 'admin',
                        'action' => 'show',
                    ],
                ],
                [
                    'name' => 'first_name',
                    'label' => 'First Name',
                    'type' => 'text',
                    'value' => '',
                    'priority' => 2,
                ],
                [
                    'name' => 'user_type',
                    'label' => 'User Type',
                    'type' => 'select',
                    'value' => '',
                    'priority' => 1,
                    'options' => ['admin', 'user'],
                ],
            ], JSON_THROW_ON_ERROR),
        ]);

        $response->assertRedirect();

        $form = Form::query()->firstOrFail();
        $this->assertSame(['user_type', 'first_name', 'admin_code'], array_column($form->sortedSchema(), 'name'));
        $this->assertSame([1, 2, 3], array_column($form->sortedSchema(), 'priority'));
        $this->assertSame('fb-select-user_type', $form->sortedSchema()[0]['class']);
        $this->assertSame('fb_admin_code', $form->sortedSchema()[2]['id']);
    }

    public function test_blade_export_is_generated(): void
    {
        $form = Form::query()->create([
            'name' => 'Profile Capture',
            'domain' => 'Domain A',
            'schema' => [
                [
                    'name' => 'email_address',
                    'label' => 'Email Address',
                    'type' => 'email',
                    'value' => '',
                    'class' => 'fb-email-email_address',
                    'id' => 'fb_email_address',
                    'priority' => 1,
                    'options' => null,
                    'conditions' => null,
                ],
            ],
        ]);

        $response = $this->post(route('forms.export', $form));

        $response->assertRedirect(route('forms.edit', $form));
        $this->assertFileExists($form->exportFilePath());
        $this->assertStringContainsString('Generated from the Form Builder export.', file_get_contents($form->exportFilePath()));
    }
}
