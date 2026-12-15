<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_settings', function (Blueprint $table) {
            $table->id();
            $table->string('school_name')->default('SMK Negeri 3 Palu');
            $table->string('letterhead_path')->nullable();
            $table->string('city')->default('Palu');
            $table->string('principal_name')->default('H. Hamka, S.Pd');
            $table->string('principal_nip')->nullable();
            $table->string('asset_officer_name')->default("Ahmad Syafi'i, S.Pd.I");
            $table->string('asset_officer_nip')->nullable();
            $table->string('active_semester')->default('Ganjil 2026/2027');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_settings');
    }
};
