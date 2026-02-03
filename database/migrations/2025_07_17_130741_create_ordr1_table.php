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
        Schema::create('ordr1', function (Blueprint $table) {
            $table->id();
            $table->string('OrdrId');
            $table->foreign('OrdrId')->references('id')->on('ordr');
            $table->string('ItmCode');
            $table->foreign('ItmCode')->references('ItmCode')->on('oitm');
            $table->float('Ordr1ItmQty');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ordr1');
    }
};
