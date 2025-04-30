<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('chuyen_khoa', function (Blueprint $table) {
            $table->id();
            $table->string('ten_chuyen_khoa');
            $table->text('mo_ta')->nullable();
            $table->enum('trang_thai', ['Hoạt động', 'Ngừng hoạt động'])->default('Hoạt động');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chuyen_khoa');
    }
};
