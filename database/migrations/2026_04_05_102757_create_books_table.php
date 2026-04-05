<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->year('year');
            $table->string('publisher');
            $table->string('city');
            $table->string('cover')->nullable();

            // WAJIB: samakan tipe dengan id()
            $table->unsignedBigInteger('bookshelf_id');
            $table->unsignedBigInteger('category_id');

            $table->timestamps();

            // FOREIGN KEY (manual biar aman)
            $table->foreign('bookshelf_id')
                  ->references('id')
                  ->on('bookshelves')
                  ->onDelete('cascade');

            $table->foreign('category_id')
                  ->references('id')
                  ->on('categories')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};