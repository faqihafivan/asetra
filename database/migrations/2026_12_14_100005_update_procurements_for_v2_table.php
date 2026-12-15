<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('procurements', function (Blueprint $table) {
            $table->unsignedBigInteger('funding_source_id')->nullable()->change();
        });

        Schema::table('procurement_items', function (Blueprint $table) {
            $table->foreignId('funding_source_id')->nullable()->after('item_id')->constrained('funding_sources')->restrictOnDelete();
            $table->foreignId('initial_location_id')->nullable()->after('funding_source_id')->constrained('locations')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('procurement_items', function (Blueprint $table) {
            $table->dropForeign(['funding_source_id']);
            $table->dropForeign(['initial_location_id']);
            $table->dropColumn(['funding_source_id', 'initial_location_id']);
        });
    }
};
