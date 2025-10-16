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
        Schema::create('nastraivaem_texts', function (Blueprint $table) {
            $table->id();
            $table->text('text');
            $table->bigInteger('nastraivaem_title_id')->unsigned();
            $table->foreign('nastraivaem_title_id')->references('id')->on('nastraivaem_texts')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nastraivaem_texts');
    }
};
