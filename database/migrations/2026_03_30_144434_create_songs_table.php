<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('songs', function (Blueprint $table) {
            $table->engine = 'InnoDB'; // 🔴 IMPORTANT

            $table->id();

            $table->string('artist', 191);
            $table->string('title', 191);

            $table->string('artist_normalized', 191);
            $table->string('title_normalized', 191);

            $table->text('youtube_url');

            $table->timestamps();

            $table->unique(
                ['artist_normalized', 'title_normalized'],
                'songs_unique_artist_title'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('songs');
    }
};