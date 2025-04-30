<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChuyenKhoa extends Model
{
    protected $table = 'chuyen_khoa';
    protected $fillable = ['ten_chuyen_khoa', 'mo_ta', 'trang_thai'];

    public function doctors()
    {
        return $this->hasMany(Doctor::class, 'chuyen_khoa_id');
    }
}
