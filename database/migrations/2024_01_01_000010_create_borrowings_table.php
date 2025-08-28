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
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_code')->unique()->comment('Transaction code');
            $table->foreignId('member_id')->constrained('members')->onDelete('cascade');
            $table->foreignId('book_id')->constrained('books')->onDelete('cascade');
            $table->datetime('borrowed_at')->comment('Borrow date and time');
            $table->date('due_date')->comment('Due date');
            $table->datetime('returned_at')->nullable()->comment('Return date and time');
            $table->integer('fine_amount')->default(0)->comment('Fine amount in rupiah');
            $table->enum('status', ['borrowed', 'returned', 'overdue'])->default('borrowed')->comment('Borrowing status');
            $table->text('notes')->nullable()->comment('Additional notes');
            $table->timestamps();
            
            $table->index('transaction_code');
            $table->index('borrowed_at');
            $table->index('due_date');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};