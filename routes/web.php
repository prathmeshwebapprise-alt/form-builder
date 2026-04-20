<?php

use App\Http\Controllers\FormController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/forms');

Route::resource('forms', FormController::class);
Route::post('/forms/{form}/export', [FormController::class, 'export'])->name('forms.export');
