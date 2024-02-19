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
        Schema::table('companies', function (Blueprint $table) {
            $table->string('opening_days')->nullable(true);
            $table->string('opening_hours')->nullable(true);
            $table->string('floor')->nullable(true);
            $table->string('from_time')->nullable(true);
            $table->string('to_time')->nullable(true);
            $table->string('boys_from_time')->nullable(true);
            $table->string('boys_to_time')->nullable(true);
            $table->string('girls_from_time')->nullable(true);
            $table->string('girls_to_time')->nullable(true);
            $table->string('contact_no')->nullable(true);
            $table->string('company_look')->nullable(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
           $table->dropColumn('opening_days');
           $table->dropColumn('opening_hours');
           $table->dropColumn('floor');
           $table->dropColumn('from_time');
           $table->dropColumn('to_time');
           $table->dropColumn('boys_from_time');
           $table->dropColumn('boys_to_time');
           $table->dropColumn('girls_from_time');
           $table->dropColumn('girls_to_time');
           $table->dropColumn('contact_no');
           $table->dropColumn('company_look');
        });
    }
};
