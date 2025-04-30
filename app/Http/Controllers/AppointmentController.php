<?php

// app/Http/Controllers/AppointmentController.php
namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
// use App\Models\Appointment;
use App\Models\AvailableTime;
use App\Models\Appointment;
use Illuminate\Http\Request;
// use App\Models\Doctor;
// use App\Models\ChuyenKhoa;
// use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{

    public function index()
    {
        // Lây danh sách lịch hẹn
        $appointments = Appointment::all();

        return response()->json($appointments);
    }

    // Lưu lịch hẹn
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'dob' => 'required|date',
            'department_id' => 'required|exists:chuyen_khoa,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|string',
            'reason' => 'required|string',
        ]);

        dd($validated);

        $appointment = Appointment::create($validated);

        return response()->json(['message' => 'Đặt lịch thành công!', 'id' => $appointment->id]);
    }

    public function getAvailableTimes($doctorId, $date)
    {
        // Lấy danh sách giờ khám có sẵn cho bác sĩ vào ngày đã chọn
        $times = AvailableTime::where('doctor_id', $doctorId)
            ->where('date', $date)
            ->where('is_available', true)
            ->get(['time']);

            // Định dạng lại dữ liệu để trả về cho frontend
            $formattedTimes = $times->map(function($slot) {
                return [
                    'value' => $slot->time,
                    'label' => $slot->time // Có thể định dạng lại nếu cần
                ];
            });
            return response()->json($formattedTimes);
    }
}
