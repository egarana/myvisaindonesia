<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\InboxController;

Route::get('/', function () {
    return Inertia::render('Home', []);
})->name('home.index');

Route::get('/about', function () {
    return Inertia::render('About', []);
})->name('about.index');

Route::get('/services', function () {
    return Inertia::render('Services', []);
})->name('services.index');

Route::get('/contact', function () {
    return Inertia::render('Contact', []);
})->name('contact.index');

// SERVICES

Route::get('/visa-services', function () {
    return Inertia::render('Services/VisaServices', []);
})->name('visa-services.index');

Route::get('/kitas-services', function () {
    return Inertia::render('Services/KitasServices', []);
})->name('kitas-services.index');

Route::get('/company-establishment', function () {
    return Inertia::render('Services/CompanyEstablishment', []);
})->name('company-establishment.index');

Route::get('/extension', function () {
    return Inertia::render('Services/Extension', []);
})->name('extension.index');

// CONTACT

Route::post('/inbox', [InboxController::class, 'sendMail'])->name('inbox.store');

// Route::get('/inbox', function(){
//     $email = new SendEmail();
//     Mail::to('ask@myvisaindonesia.com')->send($email);

//     return 'success';
// });

// ********************************************************* //

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});
