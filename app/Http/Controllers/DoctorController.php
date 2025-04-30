<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Specialty; // Thêm import cho model Specialty
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class DoctorController extends Controller
{
    public function index()
    {
        return Doctor::with('chuyenKhoa')->get()->map(function ($doctor) {
            return [
                'id' => $doctor->id,
                'ho_ten' => $doctor->ho_ten,
                'so_dien_thoai' => $doctor->so_dien_thoai,
                'email' => $doctor->email,
                'avatar_url' => $doctor->avatar_url,
                'trang_thai' => $doctor->trang_thai,
                'chuyen_khoa_id' => $doctor->chuyen_khoa_id,
                'ten_chuyen_khoa' => $doctor->chuyenKhoa ? $doctor->chuyenKhoa->ten_chuyen_khoa : 'Không xác định'
            ];
        });

        $doctors = Doctor::all();
        return response()->json($doctors);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ho_ten' => 'required|string|max:255',
            'chuyen_khoa_id' => 'required|integer',
            'so_dien_thoai' => 'required|string|max:15|unique:doctors',
            'email' => 'required|email|max:255|unique:doctors',
            'trang_thai' => 'required|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Xử lý ảnh nếu có
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('doctors', 'public');
            $validated['avatar_url'] = Storage::url($path);
        }

        $doctor = Doctor::create($validated);
        return response()->json($doctor, 201);
    }

    public function show($id)
    {
        return Doctor::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'ho_ten' => 'required|string|max:255',
            'chuyen_khoa_id' => 'required|integer',
            'so_dien_thoai' => 'required|string|max:15|unique:doctors,so_dien_thoai,' . $id,
            'email' => 'required|email|max:255|unique:doctors,email,' . $id,
            'trang_thai' => 'sometimes|in:Đang làm việc, Nghỉ việc',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $doctor = Doctor::findOrFail($id);
        $doctor->ho_ten = $validated['ho_ten'];
        $doctor->chuyen_khoa_id = $validated['chuyen_khoa_id'];
        $doctor->so_dien_thoai = $validated['so_dien_thoai'];
        $doctor->email = $validated['email'];
        $doctor->trang_thai = $validated['trang_thai'];

        // Cập nhật avatar_url nếu có
        if ($request->hasFile('avatar')) {
            // Xóa ảnh cũ nếu có
            if ($doctor->avatar_url) {
                Storage::disk('public')->delete($doctor->avatar_url);
            }
            $path = $request->file('avatar')->store('doctors', 'public');
            $doctor->avatar_url = Storage::url($path);
        }

        $doctor->save();

        return response()->json($doctor, 200);
    }

    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);

        // Xóa ảnh nếu có
        if ($doctor->avatar_url) {
            Storage::disk('public')->delete($doctor->avatar_url);
        }

        $doctor->delete();

        return response()->json(null, 204);
    }
}