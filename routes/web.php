<?php

use App\Http\Controllers\Auth\SocialLoginController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\InboxController;
use App\Http\Controllers\NumberController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\ApiKeyController;
use App\Http\Controllers\WhatsAppEmbeddedSignupController;
use Illuminate\Support\Facades\Route;

// Public pages on the app domain (marketing site lives on WordPress)
Route::get('/', fn () => redirect()->route('login'));
Route::get('/privacy', fn () => redirect('https://wazora.app/privacy.html'))->name('privacy');
Route::get('/terms', fn () => redirect('https://wazora.app/terms.html'))->name('terms');
Route::get('/data-deletion', fn () => redirect('https://wazora.app/data-deletion.html'))->name('data-deletion');

// Auth (email, Google, Facebook)
Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => view('auth.login'))->name('login');
    Route::get('/auth/{provider}/redirect', [SocialLoginController::class, 'redirect'])
        ->whereIn('provider', ['google', 'facebook'])->name('social.redirect');
    Route::get('/auth/{provider}/callback', [SocialLoginController::class, 'callback'])
        ->whereIn('provider', ['google', 'facebook'])->name('social.callback');
});

Route::post('/logout', function (\Illuminate\Http\Request $request) {
    auth()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

Route::middleware(['auth', 'verified'])->group(function () {
    // Billing comes first: nothing WhatsApp-related unlocks before a subscription
    Route::get('/billing', [BillingController::class, 'show'])->name('billing');
    Route::post('/billing/checkout', [BillingController::class, 'checkout'])->name('billing.checkout');

    Route::middleware('subscribed')->group(function () {
        Route::get('/inbox', [InboxController::class, 'index'])->name('inbox');
        Route::get('/inbox/{conversation}', [InboxController::class, 'show'])->name('inbox.show');
        Route::post('/inbox/{conversation}/messages', [InboxController::class, 'send'])->name('inbox.send');

        Route::get('/numbers', [NumberController::class, 'index'])->name('numbers');
        Route::post('/numbers/signup-session', [WhatsAppEmbeddedSignupController::class, 'start'])
            ->name('numbers.signup');
        Route::delete('/numbers/{number}', [NumberController::class, 'disconnect'])->name('numbers.disconnect');

        Route::get('/templates', [TemplateController::class, 'index'])->name('templates');
        Route::post('/templates', [TemplateController::class, 'store'])->name('templates.store');

        Route::get('/api-keys', [ApiKeyController::class, 'index'])->name('api-keys');
        Route::post('/api-keys', [ApiKeyController::class, 'store'])->name('api-keys.store');
        Route::delete('/api-keys/{key}', [ApiKeyController::class, 'destroy'])->name('api-keys.destroy');
    });
});

// Meta webhooks: verified by signature, not by session
Route::match(['get', 'post'], '/webhooks/whatsapp', [\App\Http\Controllers\WhatsAppWebhookController::class, 'handle'])
    ->withoutMiddleware(['web'])
    ->name('webhooks.whatsapp');
