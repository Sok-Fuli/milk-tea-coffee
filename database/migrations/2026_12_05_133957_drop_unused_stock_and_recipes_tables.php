<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('stock_and_recipes_tables');
    }

    public function down(): void
    {
        Schema::create('stock_and_recipes_tables', function ($table) {
            $table->id();
            $table->timestamps();
        });
    }
};
