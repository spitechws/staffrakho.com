<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if index exists before trying to drop it
        $indexExists = collect(DB::select("SHOW INDEX FROM users WHERE Key_name = 'users_mobile_unique'"))->isNotEmpty();

        if ($indexExists) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique(['mobile']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
