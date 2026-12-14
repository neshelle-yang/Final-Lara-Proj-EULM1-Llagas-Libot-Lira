<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id('book_id');
            $table->foreignId('book_category_id')->constrained('categories', 'category_id');
            $table->string('title');
            $table->string('author');
            $table->string('isbn')->unique();
            $table->string('publisher')->nullable();
            $table->integer('publication_year')->nullable();
            $table->integer('quantity');
            $table->integer('available_copies');
            $table->string('shelf_location')->nullable();
            $table->enum('book_status', ['Available', 'Unavailable', 'Archived'])->default('Available');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
