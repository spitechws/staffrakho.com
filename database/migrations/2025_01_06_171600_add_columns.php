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
        Schema::table('message', function (Blueprint $table) {
            $table->text('summary')->nullable(true);
            $table->string('group')->nullable(true);
            $table->string('video')->nullable(true);
            $table->string('page_display')->nullable(true);            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('message', function (Blueprint $table) {
            $table->dropColumn('summary');
            $table->dropColumn('group');
            $table->dropColumn('video');
            $table->dropColumn('page_display');
        });
    }
};
