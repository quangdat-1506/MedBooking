<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Events\DepartmentUpdated;
use Illuminate\Routing\Controller;
use App\Models\ChuyenKhoa;

class DepartmentController extends Controller
{
    public function index()
    {
        return ChuyenKhoa::all();
        // $departments = Department::all();
        // return response()->json($departments);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten_chuyen_khoa' => 'required|string|max:255',
            'mo_ta' => 'nullable|string',
            'trang_thai' => 'required|string|max:255'
        ]);

        $department = ChuyenKhoa::create($validated);
        return response()->json($department, 201);
    }

    public function show(ChuyenKhoa $department)
    {
        return $department;
    }

    public function update(Request $request, ChuyenKhoa $department)
    {
        $validated = $request->validate([
            'ten_chuyen_khoa' => 'sometimes|required|string|max:255',
            'mo_ta' => 'nullable|string',
            'trang_thai' => 'sometimes|in:Hoạt động, Ngừng hoạt động'
        ]);

        $department->update($request->all());
        broadcast(new DepartmentUpdated())->toOthers();
        return response()->json($department);
    }

    public function destroy(ChuyenKhoa $department)
    {

        if ($department->doctors()->count() > 0) {
            return response()->json([
                'message' => 'Không thể xóa chuyên khoa vì còn bác sĩ đang liên kết.'
            ], 400);
        }

        $department->delete();
        return response()->json(null, 204);
    }
}
