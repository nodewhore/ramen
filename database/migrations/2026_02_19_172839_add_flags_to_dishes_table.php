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
    Schema::table('dishes', function (Blueprint $table) {
        $table->boolean('is_spicy')->default(false);
        $table->boolean('is_vegan')->default(false);
    });
}

public function down(): void
{
    Schema::table('dishes', function (Blueprint $table) {
        $table->dropColumn(['is_spicy', 'is_vegan']);
    });
}
};
