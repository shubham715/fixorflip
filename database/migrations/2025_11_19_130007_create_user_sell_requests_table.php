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
        Schema::create('user_sell_requests', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->unsignedBigInteger('brand_model_price_id');
            $table->string('status')->default('pending'); // pending, accepted, rejected, completed
            $table->timestamps();
            
            $table->foreign('brand_model_price_id')->references('id')->on('brand_model_prices')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_sell_requests');
    }
};
