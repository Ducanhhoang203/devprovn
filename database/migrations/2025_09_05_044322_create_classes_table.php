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
        Schema::create('classes', function (Blueprint $table) {
          $table->id(); // id tự tăng
            $table->string('class_name');
            $table->decimal('class_price', 10, 2)->default(0);
            $table->string('class_image')->nullable();
            $table->text('class_desc')->nullable();
            $table->longText('class_content')->nullable();
            $table->unsignedBigInteger('category_id'); // id danh mục
            $table->tinyInteger('class_status')->default(1); // 0 = ẩn, 1 = hiện
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
