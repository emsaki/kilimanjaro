<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DataTableController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EventController;
use App\Http\Middleware\CheckSubscription;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\PublicFacilityController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UserController;

Route::get('/', fn () => auth()->check() && auth()->user()->hasRole(\App\Models\Role::SUPER_ADMIN)
    ? redirect('/companies')
    : (auth()->check() ? redirect('/events') : redirect('/facilities')));
Route::get('/facilities', [PublicFacilityController::class, 'index'])->name('public.facilities.index');
Route::get('/facilities/{company:slug}', [PublicFacilityController::class, 'show'])->name('public.facilities.show');
Route::post('/facilities/{company:slug}/bookings', [PublicFacilityController::class, 'book'])
    ->middleware('throttle:10,1')
    ->name('public.facilities.book');
Route::view('/expired', 'expired');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', fn () => redirect('/login')->with('status', 'Sign up is not available yet.'))->name('register');
    Route::get('/forgot-password', fn () => redirect('/login')->with('status', 'Password reset is not available yet.'))->name('password.request');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::middleware('role:super_admin,company_admin')->group(function () {
        Route::get('/companies', [CompanyController::class, 'index']);
        Route::post('/companies', [CompanyController::class, 'store']);
        Route::put('/companies/{company}', [CompanyController::class, 'update']);

        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::put('/users/{user}', [UserController::class, 'update']);
    });

    Route::middleware('role:super_admin')->group(function () {
        Route::get('/plans', [PlanController::class, 'index']);
        Route::post('/plans', [PlanController::class, 'store']);

        Route::get('/subscriptions', [SubscriptionController::class, 'index']);
        Route::post('/subscriptions', [SubscriptionController::class, 'store']);
    });

    Route::middleware(['role:company_admin,end_user', CheckSubscription::class])->group(function () {
        Route::get('/events',[EventController::class,'index']);
        Route::post('/events',[EventController::class,'store']);
        Route::patch('/events/{id}/approve',[EventController::class,'approve']);
        Route::patch('/events/{id}/reject',[EventController::class,'reject']);

        Route::get('/bookings', [BookingController::class, 'index']);
        Route::post('/bookings', [BookingController::class, 'store']);
        Route::patch('/bookings/{id}/approve', [BookingController::class, 'approve']);
        Route::patch('/bookings/{id}/cancel', [BookingController::class, 'cancel']);

        Route::get('/api/datatables/events', [DataTableController::class, 'events']);
        Route::get('/api/datatables/bookings', [DataTableController::class, 'bookings']);
    });

    Route::middleware('role:super_admin')->group(function () {
        Route::get('/api/datatables/companies', [DataTableController::class, 'companies']);
        Route::get('/api/datatables/plans', [DataTableController::class, 'plans']);
        Route::get('/api/datatables/subscriptions', [DataTableController::class, 'subscriptions']);
    });
});
