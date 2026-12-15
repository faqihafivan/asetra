<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->string('item_type')->default('aset')->after('name');
            $table->string('kir_group')->default('utama')->after('item_type');
            $table->string('model_type')->nullable()->after('brand');
            $table->string('size')->nullable()->after('model_type');
            $table->string('material')->nullable()->after('size');
            $table->unsignedBigInteger('location_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['item_type', 'kir_group', 'model_type', 'size', 'material']);
        });
    }
};
