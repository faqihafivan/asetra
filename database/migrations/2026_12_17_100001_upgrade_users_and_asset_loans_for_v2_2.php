<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('operator')->change();
        });

        Schema::table('asset_loans', function (Blueprint $table) {
            $table->dropUnique(['loan_number']);
            $table->index('loan_number');
        });
    }

    public function down(): void
    {
        Schema::table('asset_loans', function (Blueprint $table) {
            $table->dropIndex(['loan_number']);
            $table->unique('loan_number');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('operator')->change();
        });
    }
};
