<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallet_addresses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('wallet_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('network_id')->constrained()->cascadeOnDelete();
            $table->string('address');
            $table->longText('private_key')->nullable();
            $table->timestamps();

            $table->unique(['wallet_id', 'network_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallet_addresses');
    }
};
