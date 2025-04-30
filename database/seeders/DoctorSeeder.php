<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DoctorSeeder extends Seeder
{
    public function run()
    {
        DB::table('doctors')->insert([
            [
                'name' => 'Dr. Nguyễn Văn A',
                'email' => 'dr.a@example.com',
                'chuyen_khoa_id' => 1, // ID chuyên khoa Tim mạch
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dr. Trần Thị B',
                'email' => 'dr.b@example.com',
                'chuyen_khoa_id' => 2, // ID chuyên khoa Thần kinh
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
