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
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('news_title');
            $table->string('news_slug')->unique();
            $table->string('news_image');
            // $table->string('news_author');
            $table->foreignId('news_author_id')->constrained(
                table: 'users', indexName: 'news_author_id'
            );
            $table->foreignId('news_category_id')->constrained(
                table: 'categories', indexName: 'news_category_id'
            );
            $table->date('news_date');
            $table->text('news_content');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
