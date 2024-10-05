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
        Schema::table('jobs', function (Blueprint $table) {
            $table->string('pin_code', 10)->nullable(true);
            $table->integer('required_education')->nullable(true);
            $table->text('required_skills')->nullable(true);
            $table->string('preferred_call_time', 30)->nullable(true);
            $table->string('phone', 20)->nullable(true);
            $table->string('email', 50)->nullable(true);
            $table->string('whatsapp', 20)->nullable(true);
            $table->tinyInteger('direct_apply')->default(1);
            $table->tinyInteger('call_apply')->default(0);
            $table->tinyInteger('message_apply')->default(0);
            $table->tinyInteger('whatsapp_apply')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropColumn('pin_code');
            $table->dropColumn('required_education');
            $table->dropColumn('required_skills');
            $table->dropColumn('preferred_call_time');
            $table->dropColumn('phone');
            $table->dropColumn('email');
            $table->dropColumn('whatsapp');
            $table->dropColumn('direct_apply');
            $table->dropColumn('call_apply');
            $table->dropColumn('message_apply');
            $table->dropColumn('whatsapp_apply');
        });
    }
};
