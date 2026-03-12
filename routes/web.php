<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdmissionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', function () {
    return view('welcome');
})->name('home');

// About
Route::get('/about', function () {
    return view('pages.about');
})->name('about');

// Academics
Route::get('/departments', function () {
    return view('pages.departments');
})->name('departments');

Route::get('/career-alumni', function () {
    return view('pages.career-alumni');
})->name('career-alumni');

Route::get('/research', function () {
    return view('pages.research');
})->name('research');

Route::get('/labs', function () {
    return view('pages.labs');
})->name('labs');

// Faculty
Route::get('/faculty', function () {
    return view('pages.faculty');
})->name('faculty');

Route::get('/faculty-directory', function () {
    return view('pages.faculty-directory');
})->name('faculty-directory');

Route::get('/faculty-profiles', function () {
    return view('pages.faculty-profiles');
})->name('faculty-profiles');

Route::get('/research-publications', function () {
    return view('pages.research-publications');
})->name('research-publications');

Route::get('/visiting-adjunct-faculty', function () {
    return view('pages.visiting-adjunct-faculty');
})->name('visiting-adjunct-faculty');

// Student Life
Route::get('/students', function () {
    return view('pages.students');
})->name('students');

Route::get('/campus-life', function () {
    return view('pages.campus-life');
})->name('campus-life');

Route::get('/societies-clubs', function () {
    return view('pages.societies-clubs');
})->name('societies-clubs');

Route::get('/sports-recreation', function () {
    return view('pages.sports-recreation');
})->name('sports-recreation');

Route::get('/hostel-accommodation', function () {
    return view('pages.hostel-accommodation');
})->name('hostel-accommodation');

// Finance
Route::get('/finance', function () {
    return view('pages.finance');
})->name('finance');

Route::get('/fee-structure', function () {
    return view('pages.fee-structure');
})->name('fee-structure');

Route::get('/scholarships-aid', function () {
    return view('pages.scholarships-aid');
})->name('scholarships-aid');

Route::get('/payment-methods', function () {
    return view('pages.payment-methods');
})->name('payment-methods');

// Research (Additional)
Route::get('/research-centers-labs', function () {
    return view('pages.research-centers-labs');
})->name('research-centers-labs');

Route::get('/research-projects-grants', function () {
    return view('pages.research-projects-grants');
})->name('research-projects-grants');

Route::get('/publications-conferences', function () {
    return view('pages.publications-conferences');
})->name('publications-conferences');

Route::get('/innovation-patents-industry', function () {
    return view('pages.innovation-patents-industry');
})->name('innovation-patents-industry');

// Contact
Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

// Admission
Route::get('/admission-criteria', function () {
    return view('pages.admission-criteria');
})->name('admission-criteria');

Route::post('/apply', [AdmissionController::class, 'store'])->name('admission.apply');
