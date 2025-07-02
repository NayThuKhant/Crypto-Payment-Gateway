<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('networks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->integer('chain_id');
            $table->string('node_url')->nullable();
            $table->integer('confirmations_required');
            $table->integer('last_block')->nullable();
            $table->timestamps();
        });

        Schema::create('crypto_network', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('network_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('crypto_id')->constrained()->cascadeOnDelete();
            $table->string('contract_address')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('networks');
        Schema::dropIfExists('crypto_network');
    }
};
