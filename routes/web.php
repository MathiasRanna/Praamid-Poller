<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FerryRequestController;
use App\Models\FerryRequest;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Inertia\Inertia;

Route::get('/', function () {
    
    $props = [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ];

    $props['ferryRequests'] = auth()->check()
        ? FerryRequest::where('user_id', auth()->id())
            ->orderBy('ferry_date', 'desc')
            ->orderBy('time_from', 'desc')
            ->get()
        : [];

    return Inertia::render('Welcome', $props);
});


// Language switching route
Route::get('/language/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'et'])) {
        Session::put('locale', $locale);
    }
    return redirect()->back();
})->name('language.switch');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Ferry Request routes
    Route::post('/ferry-requests', [FerryRequestController::class, 'store'])->name('ferry-requests.store');
    Route::get('/ferry-requests', [FerryRequestController::class, 'index'])->name('ferry-requests.index');
    Route::delete('/ferry-requests/{ferryRequest}', [FerryRequestController::class, 'destroy'])->name('ferry-requests.destroy');
});

// Signed link to keep tracking after notification (no auth required)
Route::get('/ferry-requests/{ferryRequest}/keep-tracking', [FerryRequestController::class, 'keepTracking'])
    ->name('ferry-requests.keep-tracking')
    ->middleware('signed');

require __DIR__.'/auth.php';
