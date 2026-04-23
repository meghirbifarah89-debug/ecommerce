<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop existing foreign key
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
        });
        
        // Add new foreign key with cascade delete
        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('service_id')
                  ->references('id')
                  ->on('services')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        // Drop the cascade foreign key
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
        });
        
        // Restore original foreign key
        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('service_id')
                  ->references('id')
                  ->on('services');
        });
    }
};