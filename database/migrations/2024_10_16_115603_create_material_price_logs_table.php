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
        Schema::create('material_price_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained('materials')->onDelete('cascade');
            $table->foreignId('attribute_id')->constrained('material_attributes')->onDelete('cascade');
            $table->decimal('price', 10, 2);
            $table->enum('source', ['manual','api', 'bulk_upload'])->default('manual');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('material_price_logs', function (Blueprint $table) {
            $table->dropForeign(['material_id']);
            $table->dropForeign(['attribute_id']);
        });

        Schema::dropIfExists('material_price_logs');
    }
};
