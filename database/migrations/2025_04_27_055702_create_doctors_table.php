<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('ho_ten');
            $table->string('so_dien_thoai');
            $table->string('email')->unique();
            $table->string('avatar_url')->nullable();
            $table->enum('trang_thai', ['Đang làm việc', 'Nghỉ việc'])->default('Đang làm việc');
            $table->timestamps();
            $table->foreignId('chuyen_khoa_id')->constrained('chuyen_khoa');
        });
    }

    public function down()
    {
        Schema::dropIfExists('doctors');
    }
};
