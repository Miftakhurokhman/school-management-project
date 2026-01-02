<?php

use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('login');
    })->name('login');

    Route::get('/', function () {
        return redirect()->route('login');
    });
});

Route::middleware('auth')->group(function () {
    
    Route::get('/daftar-siswa', function () {
        return view('student-list');
    })->name('student.index');

    Route::get('/daftar-guru', function() {
        return view('teacher-list');
    })->name('teacher.index');

    Route::get('/daftar-kelas', function() {
        return view('class-list');
    })->name('class.index');
    
    Route::get('/daftar-orang-tua', function() {
        return view('parent-list');
    })->name('parent.index');

    Route::get('/daftar-siswa-dan-guru', function() {
        return view('teacher-and-student-list');
    })->name('student-and-teacher.index');
});