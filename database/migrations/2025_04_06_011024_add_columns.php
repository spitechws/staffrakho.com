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
            $table->integer('work_experience')->default(0)->comment('Work Experience');
            $table->integer('salary_expectation')->default(0)->comment('Salary Expectation');
            $table->integer('job_preference')->default(0)->comment('Job Preference');
            $table->integer('experienced_business_type')->default(0)->comment('Experienced Business Type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn('work_experience');
            $table->dropColumn('salary_expectation');
            $table->dropColumn('job_preference');
            $table->dropColumn('experienced_business_type');
        });
    }
};
