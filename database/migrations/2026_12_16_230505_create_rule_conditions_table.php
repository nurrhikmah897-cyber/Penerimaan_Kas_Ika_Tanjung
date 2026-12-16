<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rule_conditions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rule_id')->constrained()->cascadeOnDelete();
            $table->string('kode_fakta', 10);
            $table->foreign('kode_fakta')->references('kode_fakta')->on('facts')->cascadeOnUpdate()->restrictOnDelete();
            $table->unique(['rule_id', 'kode_fakta']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rule_conditions');
    }
};
