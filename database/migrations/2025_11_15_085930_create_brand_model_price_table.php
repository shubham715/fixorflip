<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brand_model_prices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->unsignedBigInteger('brand_model_id')->nullable();
            $table->unsignedBigInteger('option1_id')->nullable();
            $table->unsignedBigInteger('option2_id')->nullable();
            $table->unsignedBigInteger('option3_id')->nullable();
            $table->unsignedBigInteger('option4_id')->nullable();
            $table->unsignedBigInteger('option5_id')->nullable();
            $table->unsignedBigInteger('option6_id')->nullable();
            $table->unsignedBigInteger('option7_id')->nullable();
            $table->unsignedBigInteger('device_condition_id')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->boolean('status')->nullable()->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brand_model_price');
    }
};
