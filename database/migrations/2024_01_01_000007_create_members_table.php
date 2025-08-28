<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('member_id')->unique()->comment('Member identification number');
            $table->string('barcode')->unique()->comment('Member barcode');
            $table->string('name')->comment('Member full name');
            $table->string('email')->unique()->comment('Member email');
            $table->string('phone')->nullable()->comment('Member phone number');
            $table->enum('type', ['siswa', 'guru', 'staff'])->default('siswa')->comment('Member type');
            $table->foreignId('class_id')->nullable()->constrained('classes')->onDelete('set null');
            $table->foreignId('major_id')->nullable()->constrained('majors')->onDelete('set null');
            $table->string('address')->nullable()->comment('Member address');
            $table->enum('status', ['active', 'inactive'])->default('active')->comment('Member status');
            $table->date('joined_date')->comment('Member join date');
            $table->string('photo_path')->nullable()->comment('Member photo path');
            $table->timestamps();
            
            $table->index('member_id');
            $table->index('barcode');
            $table->index('name');
            $table->index('email');
            $table->index('type');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};