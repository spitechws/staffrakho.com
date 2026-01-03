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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_type')->nullable();
            $table->string('user_name')->nullable();
            $table->string('user_email')->nullable();
            $table->string('action'); // GET, POST, PUT, DELETE, PATCH
            $table->string('route');
            $table->string('method'); // HTTP method
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->text('request_data')->nullable(); // JSON encoded request data
            $table->integer('status_code')->nullable();
            $table->text('response_message')->nullable();
            $table->string('module')->nullable(); // admin, api, etc.
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('created_at');
            $table->index('module');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
