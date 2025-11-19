<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('device_conditions', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->nullable()->after('name');
            $table->text('description')->nullable()->after('category_id');
        });
    }

    public function down()
    {
        Schema::table('device_conditions', function (Blueprint $table) {
            $table->dropColumn(['category_id', 'description']);
        });
    }
};
