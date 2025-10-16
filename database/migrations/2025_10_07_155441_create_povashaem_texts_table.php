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
        Schema::create('povashaem_texts', function (Blueprint $table) {
            $table->id();
            $table->text('text');
            $table->bigInteger('povashaem_title_id')->unsigned();
            $table->foreign('povashaem_title_id')->references('id')->on('povashaem_texts')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('povashaem_texts');
    }
};
