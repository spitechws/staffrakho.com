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
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('sub_district')->nullable(true);
            $table->string('village')->nullable(true);
            $table->string('disability_details')->nullable(true);
            $table->string('age_range')->nullable(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn('sub_district');
            $table->dropColumn('village');
            $table->dropColumn('disability_details');
            $table->dropColumn('age_range');
        });
    }
};
