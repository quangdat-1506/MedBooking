<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\SpecialtyController;
use App\Models\ChuyenKhoa;

Route::apiResource('departments', DepartmentController::class);
Route::apiResource('doctors', DoctorController::class);

Route::get('/chuyen-khoa/count', function () {
    return response()->json(['count' => ChuyenKhoa::count()]);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Đặt lịch hẹn
Route::post('/appointments', [AppointmentController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    // Lấy danh sách chuyên khoa
    Route::get('/chuyen-khoa', [AppointmentController::class, 'getSpecialties']);

    // Lấy danh sách bác sĩ theo chuyên khoa
    Route::get('/doctors/{specialty}', [AppointmentController::class, 'getDoctorsBySpecialty']);

    // Lấy các giờ khám có sẵn
    Route::get('/available-times/{doctor}/{date}', [AppointmentController::class, 'getAvailableTimes']);

    // Đặt lịch hẹn
    // Route::post('/appointments', [AppointmentController::class, 'store']);

    // Lấy danh sách lịch hẹn của user
    Route::get('/user/appointments', [AppointmentController::class, 'getUserAppointments']);
});

// User
Route::get('/departments', [DepartmentController::class, 'index']);
Route::get('/doctors', [DoctorController::class, 'index']);
Route::get('/doctors/{specialty}', [DoctorController::class, 'getBySpecialty']);

Route::get('/available-times/{doctor}/{date}', [AppointmentController::class, 'getAvailableTimes']);

// Admin
// Route::middleware('auth:sanctum')->group(function () {
//     // Route::get('/available-times/{doctor}/{date}', [AppointmentController::class, 'getAvailableTimes']);
//     Route::post('/appointments', [AppointmentController::class, 'store']);
// });

Route::prefix('admin')->group(function () {
    Route::apiResource('doctors', 'DoctorController')->except(['index']);
});

Route::get('/doctors', 'DoctorController@index');

Route::post('/test-doctor', function (Request $request) {
    return response()->json([
        'received_data' => $request->all(),
        'files' => $request->files->all()
    ]);
});

// Lấy dữ liệu chuyên khoa từ db
Route::get('/specialties', [SpecialtyController::class, 'index']);

// Lich hen
Route::get('/appointments', [AppointmentController::class, 'index']);
Route::get('/appointments', [AppointmentController::class, 'index']); // Admin xem danh sach lich hen
