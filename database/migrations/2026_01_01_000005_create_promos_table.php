<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('title', 120);
            $table->unsignedTinyInteger('discount_percent');
            $table->decimal('max_discount', 12, 2)->default(0);
            $table->decimal('min_purchase', 12, 2)->default(0);
            $table->unsignedInteger('quota')->default(50);
            $table->date('valid_until');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promos');
    }
};
