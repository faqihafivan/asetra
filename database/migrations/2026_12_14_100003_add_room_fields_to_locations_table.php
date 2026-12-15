<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            $table->string('room_type')->default('kelas')->after('name');
            $table->string('pic_name')->nullable()->after('room_type');
            $table->string('pic_nip')->nullable()->after('pic_name');
        });
    }

    public function down(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            $table->dropColumn(['room_type', 'pic_name', 'pic_nip']);
        });
    }
};
