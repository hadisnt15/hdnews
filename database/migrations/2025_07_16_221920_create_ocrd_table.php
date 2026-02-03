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
        Schema::create('ocrd', function (Blueprint $table) {
            $table->id();
            $table->string('CrdCode')->unique();
            $table->string('CrdName');
            $table->string('CrdAddress');
            $table->string('CrdProvince');
            $table->string('CrdCity');
            $table->string('CrdPerson');
            $table->string('CrdPhoneNum');
            $table->string('CrdTermin');
            $table->float('CrdLimit');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ocrd');
    }
};
