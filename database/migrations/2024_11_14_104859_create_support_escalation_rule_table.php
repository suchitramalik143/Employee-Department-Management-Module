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
        Schema::create('support_escalation_rule', function (Blueprint $table) {
            $table->id();
            $table->string('to_address', 250);
            $table->enum('unit', ['hours', 'days','minutes'])->default('hours');
            $table->integer('value');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_escalation_rule');
    }
};
