<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_histories', function (Blueprint $table) {
            $table->id();

            // relasi
            $table->unsignedBigInteger('attendance_id')->nullable();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('schedule_id')->nullable();

            // data
            $table->date('attendance_date');
            $table->enum('status', ['Hadir', 'Izin', 'Sakit', 'Alpa'])->default('Hadir');
            $table->text('notes')->nullable();

            // timestamps
            $table->timestamps();

            // foreign keys
            $table->foreign('attendance_id')->references('id')->on('attendances')->onDelete('set null');
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('schedule_id')->references('id')->on('schedules')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_histories');
    }
};
