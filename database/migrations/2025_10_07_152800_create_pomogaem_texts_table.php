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
        Schema::create('pomogaem_texts', function (Blueprint $table) {
            $table->id();
            $table->text('text');
            $table->bigInteger('pomogaem_title_id')->unsigned();
            $table->foreign('pomogaem_title_id')->references('id')->on('pomogaem_texts')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pomogaem_texts');
    }
};
