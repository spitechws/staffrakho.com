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
            $table->string('zip',10)->nullable(true);
            $table->string('disability',150)->nullable(true);
            $table->string('transport_facility',50)->nullable(true);
            $table->string('physically_fit',50)->nullable(true);
            $table->bigInteger('state_id')->nullable(true);
            $table->bigInteger('city_id')->nullable(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn('zip');
            $table->dropColumn('disability');
            $table->dropColumn('transport_facility');
            $table->dropColumn('physically_fit');
            $table->dropColumn('state_id');
            $table->dropColumn('city_id');
        });
    }
};
