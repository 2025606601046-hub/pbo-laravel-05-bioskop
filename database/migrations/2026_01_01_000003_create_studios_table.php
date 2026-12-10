<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('studios', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->enum('theater_type', ['Micro Cinema', 'Blackbox Stage', 'Art House Hall']);
            $table->unsignedTinyInteger('rows_count')->default(6);
            $table->unsignedTinyInteger('cols_count')->default(8);
            $table->string('premiere_rows', 50)->default('A,B');
            $table->string('sound_system', 100)->default('Dolby Surround 7.1');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studios');
    }
};
