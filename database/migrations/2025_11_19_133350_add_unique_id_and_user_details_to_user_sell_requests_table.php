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
        // Check and add columns one by one
        if (!Schema::hasColumn('user_sell_requests', 'unique_id')) {
            Schema::table('user_sell_requests', function (Blueprint $table) {
                $table->string('unique_id')->nullable()->after('id');
            });
        }
        
        if (!Schema::hasColumn('user_sell_requests', 'first_name')) {
            Schema::table('user_sell_requests', function (Blueprint $table) {
                $table->string('first_name')->nullable()->after('email');
            });
        }
        
        if (!Schema::hasColumn('user_sell_requests', 'last_name')) {
            Schema::table('user_sell_requests', function (Blueprint $table) {
                $table->string('last_name')->nullable()->after('first_name');
            });
        }
        
        if (!Schema::hasColumn('user_sell_requests', 'phone')) {
            Schema::table('user_sell_requests', function (Blueprint $table) {
                $table->string('phone')->nullable()->after('last_name');
            });
        }
        
        if (!Schema::hasColumn('user_sell_requests', 'address')) {
            Schema::table('user_sell_requests', function (Blueprint $table) {
                $table->text('address')->nullable()->after('phone');
            });
        }
        
        // Generate unique IDs for existing records
        $requests = \App\Models\UserSellRequest::whereNull('unique_id')->get();
        foreach ($requests as $request) {
            $request->unique_id = 'REQ-' . strtoupper(bin2hex(random_bytes(8)));
            $request->save();
        }
        
        // Try to add unique constraint
        try {
            Schema::table('user_sell_requests', function (Blueprint $table) {
                $table->unique('unique_id');
            });
        } catch (\Exception $e) {
            // Unique constraint may already exist, ignore error
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_sell_requests', function (Blueprint $table) {
            $table->dropColumn(['unique_id', 'first_name', 'last_name', 'phone', 'address']);
        });
    }
};
