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
        Schema::create('material_attributes', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('material_id')->unsigned();
            $table->string('title', 100);
            $table->decimal('price', 10, 2)->default(0);
            $table->enum('source', ['manual','api', 'bulk_upload'])->default('manual');
            $table->timestamps();

            $table->foreign('material_id')->references('id')->on('materials')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('material_attributes', function (Blueprint $table) {
            $table->dropForeign(['material_id']);
        });

        Schema::dropIfExists('material_attributes');
    }
};
