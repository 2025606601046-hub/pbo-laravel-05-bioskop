<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('films', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('director');
            $table->enum('category', ['Film Indie', 'Teater Panggung', 'Dokumenter', 'Animasi Eksperimental']);
            $table->string('genre', 80);
            $table->unsignedInteger('duration_minutes');
            $table->enum('age_rating', ['SU', '13+', '17+', '21+'])->default('13+');
            $table->text('synopsis');
            $table->string('poster_url')->nullable();
            $table->enum('status', ['now_showing', 'coming_soon', 'archived'])->default('now_showing');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
