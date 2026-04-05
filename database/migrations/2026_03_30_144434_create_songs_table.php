<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('songs', function (Blueprint $table) {
            $table->id();

            $table->string('artist');
            $table->string('title');

            $table->string('artist_normalized');
            $table->string('title_normalized');

            $table->text('youtube_url');

            $table->timestamps();

            $table->unique(['artist_normalized', 'title_normalized']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('songs');
    }
};