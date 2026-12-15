<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_unit_id')->constrained('asset_units')->restrictOnDelete();
            $table->string('loan_number')->unique();
            $table->string('borrower_name');
            $table->string('borrower_unit')->nullable();
            $table->text('purpose')->nullable();
            $table->date('loan_date');
            $table->date('due_date');
            $table->dateTime('returned_at')->nullable();
            $table->string('condition_before')->default('B');
            $table->string('condition_after')->nullable();
            $table->string('status')->default('dipinjam'); // dipinjam, dikembalikan
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('returned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'due_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_loans');
    }
};
