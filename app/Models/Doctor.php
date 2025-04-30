<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'ho_ten',
        'chuyen_khoa_id',
        'so_dien_thoai',
        'email',
        'trang_thai',
        'avatar_url',
    ];

    public function chuyenKhoa()
    {
        return $this->belongsTo(ChuyenKhoa::class, 'chuyen_khoa_id');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    // protected $table = 'doctors';
    // protected $fillable = ['ho_ten', 'chuyen_khoa', 'so_dien_thoai', 'email', 'avatar_url', 'trang_thai'];
}
