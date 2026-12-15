<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->restrictOnDelete();
            $table->foreignId('procurement_item_id')->nullable()->constrained('procurement_items')->nullOnDelete();
            $table->string('asset_code')->unique();
            $table->string('serial_number')->nullable();
            $table->unsignedSmallInteger('purchase_year');
            $table->foreignId('funding_source_id')->nullable()->constrained('funding_sources')->restrictOnDelete();
            $table->decimal('unit_price', 15, 2)->default(0.00);
            $table->foreignId('location_id')->constrained('locations')->restrictOnDelete();
            $table->string('condition')->default('B'); // B, KB, RB, HILANG
            $table->string('availability_status')->default('tersedia'); // tersedia, dipinjam
            $table->boolean('is_initial_balance')->default(false);
            $table->boolean('is_disposal_proposed')->default(false);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['location_id', 'condition']);
            $table->index(['item_id', 'availability_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_units');
    }
};
