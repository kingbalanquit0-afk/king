<?php

use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\ProfileController;
use App\Models\Certificate;
use App\Models\Message;
use App\Models\Resume;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;

// PUBLIC PORTFOLIO
Route::get('/', function () {
    return view('welcome', [
        'resume' => Resume::first(),
        'certificates' => Certificate::latest()->get(),
        'siteSetting' => SiteSetting::first(),
    ]);
});

// PUBLIC RESUME DOWNLOAD
Route::get('/resume/download', [PortfolioController::class, 'resumeDownload'])
    ->name('resume.download');

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ADMIN ROUTES
Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        
            Route::get('/dashboard', function () {
                return view('admin.dashboard', [
                    'resume' => Resume::first(),
                    'certificates' => Certificate::latest()->get(),
                    'siteSetting' => SiteSetting::first(),
                    'messages' => Message::latest()->get(),
                ]);
            })->name('dashboard');


        Route::post('/resume', [PortfolioController::class, 'resumeStore'])
            ->name('resume.store');

        Route::delete('/resume', [PortfolioController::class, 'resumeDestroy'])
            ->name('resume.destroy');

        Route::post('/certificates', [PortfolioController::class, 'certificateStore'])
            ->name('certificates.store');

        Route::delete('/certificates/{certificate}', [PortfolioController::class, 'certificateDestroy'])
            ->name('certificates.destroy');

        Route::post('/profile-picture', [PortfolioController::class, 'profileImageStore'])
            ->name('profile-picture.store');

        Route::delete('/profile-picture', [PortfolioController::class, 'profileImageDestroy'])
            ->name('profile-picture.destroy');
        // MESSAGES
        Route::patch('/messages/{message}/read', [MessageController::class, 'markAsRead'])
            ->name('messages.read');

        Route::delete('/messages/{message}', [MessageController::class, 'destroy'])
            ->name('messages.destroy');
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/send-message', [MessageController::class, 'store'])
    ->name('messages.store');

require __DIR__.'/auth.php';