<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    const TABLE_NAME = 'companies';
    const PHONE = 'phone';
    const WEBSITE = 'website';
    const SLOGAN = 'slogan';

    /**
     * Run the migrations.
     */
    public function up(): void
    {

        if (Schema::hasColumn(self::TABLE_NAME, self::PHONE)) {
            Schema::table(self::TABLE_NAME, function (Blueprint $table) {
                $table->dropColumn(self::PHONE);
            });
        }
        if (Schema::hasColumn(self::TABLE_NAME, self::WEBSITE)) {
            Schema::table(self::TABLE_NAME, function (Blueprint $table) {
                $table->dropColumn(self::WEBSITE);
            });
        }
        if (Schema::hasColumn(self::TABLE_NAME, self::SLOGAN)) {
            Schema::table(self::TABLE_NAME, function (Blueprint $table) {
                $table->dropColumn(self::SLOGAN);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasColumn(self::TABLE_NAME, self::PHONE)) {
            Schema::table(self::TABLE_NAME, function (Blueprint $table) {
                $table->string(self::PHONE)->nullable(true);
            });
        }
        if (!Schema::hasColumn(self::TABLE_NAME, self::WEBSITE)) {
            Schema::table(self::TABLE_NAME, function (Blueprint $table) {
                $table->string(self::WEBSITE)->nullable(true);
            });
        }
        if (!Schema::hasColumn(self::TABLE_NAME, self::SLOGAN)) {
            Schema::table(self::TABLE_NAME, function (Blueprint $table) {
                $table->string(self::SLOGAN)->nullable(true);
            });
        }
    }
};
