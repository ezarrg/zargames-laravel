<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 160)->unique();
            $table->string('title', 160);
            $table->string('tagline', 220);
            $table->text('description');
            $table->string('genre', 60);
            $table->string('platform', 60)->default('PC');
            $table->string('developer', 120);
            $table->string('publisher', 120);
            $table->date('release_date');
            $table->integer('price');
            $table->tinyInteger('discount_percent')->default(0);
            $table->decimal('rating', 2, 1)->default(0.0);
            $table->char('accent', 7)->default('#d4ff3f');
            $table->char('accent2', 7)->default('#0b0d10');
            $table->boolean('featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
