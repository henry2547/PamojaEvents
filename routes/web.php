<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PublicEventController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ScannerController; 
use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

/*
|--------------------------------------------------------------------------
| PUBLIC PAGES
|--------------------------------------------------------------------------
*/

Route::view('/', 'welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::view('/about', 'about')->name('about');

/*
|--------------------------------------------------------------------------
| PUBLIC EVENT SYSTEM (NO AUTH)
|--------------------------------------------------------------------------
*/

Route::get('/e/{slug}', [PublicEventController::class, 'show'])
    ->name('events.view');

Route::get('/tickets/view/{code}', [TicketController::class, 'view'])
    ->name('tickets.view');

/*
| Checkout + Ticketing
*/
Route::prefix('/e/{slug}')->group(function () {

    Route::get('/checkout', [TicketController::class, 'checkout'])
        ->name('tickets.checkout');

    Route::post('/checkout', [TicketController::class, 'store'])
        ->name('tickets.store');

});

/*
| Ticket Success Page
*/
Route::get('/ticket/success/{code}', [TicketController::class, 'success'])
    ->name('tickets.success');

// TEAM AREA - SHOW TICKETS
Route::get('/{current_team}/tickets', [TicketController::class, 'index'])
    ->name('tickets.index');

/*
|--------------------------------------------------------------------------
| TEAM SAAS AREA (AUTH REQUIRED)
|--------------------------------------------------------------------------
*/

Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {

        /*
        | Dashboard
        */
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        /*
        | EVENTS CRUD
        */
        Route::prefix('events')->name('events.')->group(function () {

            Route::get('/', [EventController::class, 'index'])->name('index');
            Route::get('/create', [EventController::class, 'create'])->name('create');
            Route::post('/', [EventController::class, 'store'])->name('store');

            Route::get('/{event}', [EventController::class, 'show'])->name('show');

            Route::get('/{event}/edit', [EventController::class, 'edit'])->name('edit');
            Route::put('/{event}', [EventController::class, 'update'])->name('update');

            Route::delete('/{event}', [EventController::class, 'destroy'])->name('destroy');

            /*
            | ✅ SCANNER ROUTES (ADDED)
            */
            Route::get('/{event}/scanner', [ScannerController::class, 'index'])
                ->name('scanner');

            Route::post('/{event}/verify', [ScannerController::class, 'verify'])
                ->name('verify');
        });

        /*
        | SIMPLE MODULES (KEEP CLEAN)
        */
        Route::view('/analytics', 'analytics.index')->name('analytics');
        Route::view('/users', 'users.index')->name('users.index');
        Route::view('/organizers', 'organizers.index')->name('organizers.index');
        Route::view('/payments', 'payments.index')->name('payments.index');
        Route::view('/payouts', 'payouts.index')->name('payouts.index');
        Route::view('/settings/general', 'settings.general')->name('settings.general');
        Route::view('/notifications', 'notifications.index')->name('notifications');
    });

/*
|--------------------------------------------------------------------------
| INVITATIONS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    Route::livewire(
        'invitations/{invitation}/accept',
        'pages::teams.accept-invitation'
    )->name('invitations.accept');
});

/*
|--------------------------------------------------------------------------
| SETTINGS FILE
|--------------------------------------------------------------------------
*/
require __DIR__.'/settings.php';