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
        Schema::create('job_experience', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id');
            $table->bigInteger('category_id')->comment("Job Category Id");
            $table->bigInteger('sub_category_id')->comment("Job Sub Category Id");
            $table->date('from_date')->comment("Job Joining Date");
            $table->date('to_date')->nullable(true)->comment("Job Releasing Date");
            $table->string('reason_for_change');
            $table->string('shop_name');
            $table->string('role');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_experience');
    }
};
