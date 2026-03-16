<?php
use App\Http\Controllers\TeamsController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('/about', 'about')->name('about-us');
Route::view('/courses', 'courses')->name('courses');
Route::view('/contact', 'contact')->name('contact-us');
Route::view('/register', 'register')->name('register');
Route::view('/login', 'login')->name('login');

Route::get('/teams', [TeamsController::class, 'teams']);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
