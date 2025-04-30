<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DoctorController;

// Route cho admin - ĐẶT TRƯỚC route user
Route::get('/admin', function () {
    return view('admin');
});


// Route cho user
Route::get('/{any?}', function () {
    return view('app');
})->where('any', '.*');

// Route cho API
Route::prefix('api')->group(function () {
    Route::prefix('admin')->group(function () {
        // DepartmentController routes
        Route::get('/departments', [DepartmentController::class, 'index']);
        Route::post('/departments', [DepartmentController::class, 'store']);
        Route::get('/departments/{department}', [DepartmentController::class, 'show']);
        Route::put('/departments/{department}', [DepartmentController::class, 'update']);
        Route::delete('/departments/{department}', [DepartmentController::class, 'destroy']);

        // DoctorController routes
        Route::get('/doctors', [DoctorController::class, 'index']);
        Route::get('/doctors', [DoctorController::class, 'store']);
        Route::get('/doctors/{doctor}', [DoctorController::class, 'show']);
        Route::put('/doctors/{doctor}', [DoctorController::class, 'update']);
        Route::delete('/doctors/{doctor}', [DoctorController::class, 'destroy']);
    });
});

Route::get('/chuyen-khoa/count', function () {
    return [
        'count' => \App\Models\ChuyenKhoa::count(),
        'data' => \App\Models\ChuyenKhoa::all()
    ];
});

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('doctors', DoctorController::class);
});

Route::get('/api/doctors', [DepartmentController::class, 'index']);
Route::get('api/doctors/', [DoctorController::class, 'index']);