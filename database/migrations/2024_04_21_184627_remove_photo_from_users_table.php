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
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('photo');
        });
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('opening_hours');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('photo', 190)->nullable();
        });
        Schema::table('companies', function (Blueprint $table) {
            $table->string('opening_hours', 50)->nullable();
        });
    }
};
