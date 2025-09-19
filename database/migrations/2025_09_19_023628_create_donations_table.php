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
        Schema::create('donations', function (Blueprint $table) {
                $table->id();
                $table->string('image')->nullable();       // ảnh minh họa
                $table->string('title');                   // tiêu đề
                $table->text('description')->nullable();   // mô tả
                $table->string('button_text')->nullable(); // chữ trên nút
                $table->string('button_link')->nullable(); // link của nút
                $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
