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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('isbn')->unique()->comment('Book ISBN');
            $table->string('barcode')->unique()->comment('Book barcode');
            $table->string('title')->comment('Book title');
            $table->string('author')->comment('Book author');
            $table->string('publisher')->comment('Book publisher');
            $table->integer('year')->comment('Publication year');
            $table->integer('pages')->nullable()->comment('Number of pages');
            $table->foreignId('category_id')->constrained('book_categories')->onDelete('cascade');
            $table->foreignId('type_id')->constrained('book_types')->onDelete('cascade');
            $table->foreignId('source_id')->constrained('book_sources')->onDelete('cascade');
            $table->integer('stock_total')->default(1)->comment('Total stock');
            $table->integer('stock_available')->default(1)->comment('Available stock');
            $table->text('description')->nullable()->comment('Book description');
            $table->string('cover_path')->nullable()->comment('Book cover image path');
            $table->enum('status', ['available', 'unavailable'])->default('available')->comment('Book status');
            $table->timestamps();
            
            $table->index('isbn');
            $table->index('barcode');
            $table->index('title');
            $table->index('author');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};