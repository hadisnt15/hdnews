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
        Schema::create('ordr', function (Blueprint $table) {
            $table->id();
            $table->string('OrdrRefNum')->unique();
            // $table->foreignId('OrdrCrdCode')->constrained(
            //     table: 'ocrd', indexName: 'CrdCode'
            // );
            $table->string('OrdrCrdCode');
            $table->foreign('OrdrCrdCode')->references('CrdCode')->on('ocrd');
            $table->foreignId('OrdrSlpCode')->constrained(
                table: 'oslp', indexName: 'SlpCode'
            );
            $table->dateTime('OrdrDocDate');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ordr');
    }
};
