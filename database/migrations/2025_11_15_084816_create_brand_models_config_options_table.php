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
        Schema::create('brand_models_config_options', function (Blueprint $table) {
            $table->id(); // primary key auto increment
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->unsignedBigInteger('brand_model_id')->nullable();
            $table->unsignedBigInteger('brand_model_config_id')->nullable();
            $table->string('name')->nullable();
            $table->text('detail')->nullable();
            $table->boolean('status')->nullable()->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brand_models_config_options');
    }
};
