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
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn('to');
            $table->string('image')->nullable(true);
            $table->string('video')->nullable(true);
            $table->string('page_display')->nullable(true);
            $table->integer('read')->default(0);
            $table->string('summary',100);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->string('to')->nullable(true);
            $table->dropColumn('image');
            $table->dropColumn('video');
            $table->dropColumn('page_display');
            $table->dropColumn('read');
            $table->dropColumn('summary');
        });
    }
};
