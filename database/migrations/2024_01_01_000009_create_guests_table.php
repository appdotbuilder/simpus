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
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Guest name');
            $table->string('institution')->nullable()->comment('Guest institution');
            $table->string('phone')->nullable()->comment('Guest phone number');
            $table->string('purpose')->comment('Visit purpose');
            $table->datetime('visit_time')->comment('Visit time');
            $table->text('notes')->nullable()->comment('Additional notes');
            $table->timestamps();
            
            $table->index('name');
            $table->index('visit_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};