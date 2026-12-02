<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bank_account_business_units', function (Blueprint $table) {

            $table->id();

            $table->foreignId('bank_account_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('business_unit_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->unique(['bank_account_id', 'business_unit_id'], 'ba_bu_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_account_business_units');
    }
};
