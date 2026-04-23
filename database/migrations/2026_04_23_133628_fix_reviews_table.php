<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('reviews', 'service_id')) {
                $table->foreignId('service_id')->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('reviews', 'rating')) {
                $table->integer('rating')->default(5);
            }
            if (!Schema::hasColumn('reviews', 'comment')) {
                $table->text('comment')->nullable();
            }
            if (!Schema::hasColumn('reviews', 'buyer_id')) {
                $table->foreignId('buyer_id')->constrained('users')->onDelete('cascade');
            }
            if (!Schema::hasColumn('reviews', 'seller_id')) {
                $table->foreignId('seller_id')->constrained('users')->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn(['service_id', 'rating', 'comment', 'buyer_id', 'seller_id']);
        });
    }
};