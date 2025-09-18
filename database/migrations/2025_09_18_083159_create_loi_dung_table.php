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
        Schema::create('loi_dung', function (Blueprint $table) {
            $table->id();
            $table->string('ten');                  // Tên người
            $table->string('chuc_danh');            // Chức danh
            $table->string('anh')->nullable();      // Ảnh đại diện
            $table->text('noi_dung');               // Nội dung lời chứng thực
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loi_dung');
    }
};
