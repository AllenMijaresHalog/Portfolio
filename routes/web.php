<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing-page');
});

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');
    Route::get('/personal-information', fn() => view('admin.personal-information'))->name('admin.personal-information');
    Route::get('/clients', fn() => view('admin.clients'))->name('admin.clients');
    Route::get('/qualifications', fn() => view('admin.qualifications'))->name('admin.qualifications');
    Route::get('/projects', fn() => view('admin.projects'))->name('admin.projects');
    Route::get('/testimonials', fn() => view('admin.testimonials'))->name('admin.testimonials');
    Route::get('/contact-requests', fn() => view('admin.contact-requests'))->name('admin.contact-requests');
});

// Qualifications
Route::prefix('admin/qualifications')->name('admin.qualifications.')->group(function () {
    Route::view('/skills', 'admin.qualifications.skills')->name('skills');
    Route::view('/education', 'admin.qualifications.education')->name('education');
    Route::view('/experience', 'admin.qualifications.experience')->name('experience');
    Route::view('/certificates', 'admin.qualifications.certificates')->name('certificates');
});



