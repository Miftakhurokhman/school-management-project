<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/daftar-siswa', [function () {
    return view('student-list');
}]);

Route::get('/daftar-guru', [function() {
    return view('teacher-list');
}]);

Route::get('/daftar-kelas', [function() {
    return view('class-list');
}]);