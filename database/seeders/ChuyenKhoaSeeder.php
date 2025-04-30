<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChuyenKhoaSeeder extends Seeder
{
    public function run()
    {
        $chuyenKhoa = [
            [
                'ten_chuyen_khoa' => 'Tim mạch',
                'mo_ta' => 'Khám và điều trị bệnh tim',
                'trang_thai' => 'Hoạt động',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_chuyen_khoa' => 'Thần kinh',
                'mo_ta' => 'Khám bệnh liên quan đến thần kinh',
                'trang_thai' => 'Hoạt động',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_chuyen_khoa' => 'Tiêu hóa',
                'mo_ta' => 'Khám các bệnh đường tiêu hóa',
                'trang_thai' => 'Hoạt động',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('chuyen_khoa')->insert($chuyenKhoa);
    }
}
