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
        Schema::create('markets', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('category')->nullable();
            $table->string('image_url')->nullable();
            $table->enum('status', ['active', 'closed', 'resolved'])->default('active');
            $table->enum('resolved_outcome', ['yes', 'no'])->nullable();
            $table->dateTime('end_time');
            $table->integer('pool_yes')->default(0); // number of YES shares
            $table->integer('pool_no')->default(0); // number of NO shares
            $table->integer('current_price_yes')->default(50);
            $table->integer('current_price_no')->default(50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('markets');
    }
};
