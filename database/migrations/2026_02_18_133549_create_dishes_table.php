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
    Schema::create('dishes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained()->cascadeOnDelete();

        $table->string('slug')->unique();
        $table->string('name');
        $table->string('name_cn')->nullable();
        $table->text('description')->nullable();

        $table->string('image')->nullable(); // например: images/dishes/classic__R.png

        $table->string('size_small')->nullable(); // 600 ml
        $table->unsignedInteger('price_small')->nullable(); // 470
        $table->string('size_big')->nullable(); // 900 ml
        $table->unsignedInteger('price_big')->nullable(); // 570

        $table->unsignedInteger('sort')->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dishes');
    }
};
