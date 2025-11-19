<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Drop old table if exists
        Schema::dropIfExists('brand_model_prices');

        // Create new table
        Schema::create('brand_model_prices', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->unsignedBigInteger('brand_model_id')->nullable();

            // Variation 1
            $table->unsignedBigInteger('variation_id_1')->nullable();
            $table->unsignedBigInteger('variation_option_id_1')->nullable();

            // Variation 2
            $table->unsignedBigInteger('variation_id_2')->nullable();
            $table->unsignedBigInteger('variation_option_id_2')->nullable();

            // Variation 3
            $table->unsignedBigInteger('variation_id_3')->nullable();
            $table->unsignedBigInteger('variation_option_id_3')->nullable();

            // Variation 4
            $table->unsignedBigInteger('variation_id_4')->nullable();
            $table->unsignedBigInteger('variation_option_id_4')->nullable();

            // Variation 5
            $table->unsignedBigInteger('variation_id_5')->nullable();
            $table->unsignedBigInteger('variation_option_id_5')->nullable();

            // Variation 6
            $table->unsignedBigInteger('variation_id_6')->nullable();
            $table->unsignedBigInteger('variation_option_id_6')->nullable();

            // Variation 7
            $table->unsignedBigInteger('variation_id_7')->nullable();
            $table->unsignedBigInteger('variation_option_id_7')->nullable();

            $table->decimal('price', 10, 2)->nullable();
            $table->text('note')->nullable();

            $table->tinyInteger('status')->default(1); // active/inactive

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('brand_model_prices');
    }
};
