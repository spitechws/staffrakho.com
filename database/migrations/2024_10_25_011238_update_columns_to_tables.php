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
            $table->boolean('interested_for_short_term_jobs')->default(false);
        });
        Schema::table('jobs', function (Blueprint $table) {
            $table->boolean('is_short_term_job')->default(false);
            $table->boolean('job_duration')->nullable(true);
            $table->string('village')->nullable(true);
            $table->string('sub_district')->nullable(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn('interested_for_short_term_jobs');
        });
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropColumn('is_short_term_job');
            $table->dropColumn('job_duration');
            $table->dropColumn('village');
            $table->dropColumn('sub_district');
        });
    }
};
