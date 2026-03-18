<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'plans' => config('saas.plans')
    ]);
});

// Auth Aliases for Frontend
Route::get('/login', function () {
    return redirect()->route('filament.admin.auth.login');
})->name('login');

Route::get('/register', function () {
    return redirect()->route('filament.admin.auth.register');
})->name('register');

Route::post('/stripe/webhook', [\App\Http\Controllers\StripeWebhookController::class, 'handleWebhook'])
    ->name('cashier.webhook');

// Filament Panels Redirect Fix
Route::get('/admin', function () {
    if (!auth()->check()) {
        return redirect()->route('filament.admin.auth.login');
    }

    $user = auth()->user();
    
    // Super Admin gets redirected to the Central Management Panel
    if ($user->hasRole('Super Admin')) {
        return redirect('/central');
    }

    // Regular users with a tenant
    if ($user->tenant) {
        return redirect('/admin/' . $user->tenant->slug);
    }

    // Users with no tenant yet go to registration
    return redirect('/admin/new');
});


