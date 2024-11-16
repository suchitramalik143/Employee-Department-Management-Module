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
        Schema::create('cc_address', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('support_escalation_rule_id')->unsigned();
            $table->string('cc_address', 250)->nullable();
            $table->timestamps();
            
            $table->foreign('support_escalation_rule_id')
            ->references('id')
            ->on('support_escalation_rule')
            ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cc_address');
    }
};
