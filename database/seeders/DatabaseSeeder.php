<?php

namespace Database\Seeders;

use App\Models\Form;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Form::query()->updateOrCreate(
            ['name' => 'Employee Access Request'],
            [
                'domain' => 'Domain A',
                'schema' => [
                    [
                        'name' => 'first_name',
                        'label' => 'First Name',
                        'type' => 'text',
                        'value' => '',
                        'class' => 'fb-text-first_name',
                        'id' => 'fb_first_name',
                        'priority' => 1,
                        'options' => null,
                        'conditions' => null,
                    ],
                    [
                        'name' => 'user_type',
                        'label' => 'User Type',
                        'type' => 'select',
                        'value' => '',
                        'class' => 'fb-select-user_type',
                        'id' => 'fb_user_type',
                        'priority' => 2,
                        'options' => ['admin', 'user'],
                        'conditions' => null,
                    ],
                    [
                        'name' => 'admin_code',
                        'label' => 'Admin Code',
                        'type' => 'text',
                        'value' => '',
                        'class' => 'fb-text-admin_code',
                        'id' => 'fb_admin_code',
                        'priority' => 3,
                        'options' => null,
                        'conditions' => [
                            'field' => 'user_type',
                            'operator' => 'equals',
                            'value' => 'admin',
                            'action' => 'show',
                        ],
                    ],
                ],
            ]
        );
    }
}
