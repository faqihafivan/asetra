<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('item_exits', function (Blueprint $table) {
            $table->foreignId('location_id')->nullable()->after('item_id')->constrained('locations')->restrictOnDelete();
            $table->string('semester')->nullable()->after('destination');
        });
    }

    public function down(): void
    {
        Schema::table('item_exits', function (Blueprint $table) {
            $table->dropForeign(['location_id']);
            $table->dropColumn(['location_id', 'semester']);
        });
    }
};
