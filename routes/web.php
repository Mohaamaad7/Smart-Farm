<?php

declare(strict_types=1);

use App\Http\Controllers\SwitchLocaleController;
use Illuminate\Support\Facades\Route;

// The marketing site comes later (Phase 8); until then the farm panel is the entry point.
Route::redirect('/', '/app');

Route::get('/locale/{locale}', SwitchLocaleController::class)
    ->middleware('web')
    ->name('locale.switch');
