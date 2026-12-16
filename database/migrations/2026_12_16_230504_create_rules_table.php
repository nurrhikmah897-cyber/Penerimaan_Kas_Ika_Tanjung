<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rules', function (Blueprint $table) {
            $table->id();
            $table->string('kode_rule', 10)->unique();
            $table->text('kondisi');
            $table->string('kesimpulan_kode', 10);
            $table->foreign('kesimpulan_kode')->references('kode_kesimpulan')->on('conclusions')->cascadeOnUpdate()->restrictOnDelete();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rules');
    }
};
