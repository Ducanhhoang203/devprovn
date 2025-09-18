<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('about_tabs', function (Blueprint $table) {
        $table->id();
        $table->string('tab_title');
        $table->string('tab_icon')->nullable();   // ex: fa-money-bill
        $table->text('tab_content')->nullable();
        $table->string('tab_image')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_tabs');
    }
};
