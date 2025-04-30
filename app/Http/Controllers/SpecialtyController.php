<?php

namespace App\Http\Controllers;

use App\Models\Specialty;
use App\Models\ChuyenKhoa;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SpecialtyController extends Controller
{
    public function index()
    {
        // Lấy danh sách chuyên khoa từ bảng `specialties`
        $specialties = ChuyenKhoa::all();

        // Trả về dữ liệu dưới dạng JSON
        return response()->json($specialties);
    }
}
