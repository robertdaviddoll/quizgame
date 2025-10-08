<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

use App\Http\Controllers\QuizController;

Route::get('/', function () {
    return view('welcome');
})->name('home');


Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::resource('quiz', QuizController::class)->only(['index']);
    Route::name('quiz.')->prefix('quiz')->group(function () { 
        Route::get('new', 'App\Http\Controllers\QuizController@new')->name('new');
        Route::get('join', 'App\Http\Controllers\QuizController@join')->name('join');
        Route::get('joinByCode', 'App\Http\Controllers\QuizController@joinByCode')->name('joinByCode');
        Route::get('lobby/{code}', 'App\Http\Controllers\QuizController@lobby')->name('lobby');
        Route::get('start', 'App\Http\Controllers\QuizController@start')->name('start');
        Route::get('question', 'App\Http\Controllers\QuizController@question')->name('question');
        Route::post('answer', 'App\Http\Controllers\QuizController@answer')->name('answer');
        Route::get('score', 'App\Http\Controllers\QuizController@score')->name('score');
    });
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

require __DIR__.'/auth.php';
