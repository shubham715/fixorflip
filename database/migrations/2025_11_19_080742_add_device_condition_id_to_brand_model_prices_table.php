<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('brand_model_prices', function (Blueprint $table) {
            $table->unsignedBigInteger('device_condition_id')->nullable()->after('brand_model_id');
        });
    }

    public function down()
    {
        Schema::table('brand_model_prices', function (Blueprint $table) {
            $table->dropColumn('device_condition_id');
        });
    }
};
