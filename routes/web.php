<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\ProjectController;
use App\Models\Project;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/about', function () {
    return view('pages.about');
});

Route::get('/contact', function () {
    return view('pages.contact');
});

Route::get('/test2', function () {
    return view('admin.project.index');
});

Route::get('/test2', [AdminController::class, 'index']);

Route::get('/project', [ProjectController::class, 'show']);
Route::get('/test', [ProjectController::class, 'show2']);
Route::get('/detail/{id}', [ProjectController::class, 'detail']);

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'index'])
            ->name('dashboard');

        Route::resource('/project', AdminController::class);

        Route::get('/project/export/pdf', [AdminController::class, 'exportPdf'])
             ->name('project.pdf');

        Route::get('/project/{id}/print', [AdminController::class, 'printPdf'])
            ->name('project.print');

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

    });

Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.process');

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->name('admin.logout');


// Route::get('/', function () {
//     return view('pages.home');
// });