<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ContactController;
use App\Models\TeamMember;
use App\Http\Controllers\Admin\TeamMemberController;

Route::prefix('admin')->middleware(['web'])->group(function () {
    Route::resource('team-members', TeamMemberController::class);
});

Route::get('/about', function () {
    $team = TeamMember::all();
    return view('about', compact('team'));
})->name('about');

// Show the contact page
Route::view('/contact-submit', 'contact')->name('contact.store');

// Handle form submission
Route::post('/contact-submit', [ContactController::class, 'store'])->name('contact.store');

Route::resource('services', ServiceController::class);
Route::view('/', 'home');
Route::view('/clients', 'clients')->name('clients');
Route::view('/careers', 'careers')->name('careers');
Route::view('/contact', 'contact')->name('contact');
Route::view('/login', 'login');