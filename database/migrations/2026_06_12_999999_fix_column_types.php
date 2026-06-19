<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('positions', function (Blueprint $table) {
            $table->decimal('shares', 15, 4)->change();
        });

        Schema::table('markets', function (Blueprint $table) {
            $table->decimal('pool_yes', 15, 2)->change();
            $table->decimal('pool_no', 15, 2)->change();
            $table->decimal('current_price_yes', 10, 2)->change();
            $table->decimal('current_price_no', 10, 2)->change();
        });

        Schema::table('positions', function (Blueprint $table) {
            $table->unique(['user_id', 'market_id']);
        });

        DB::statement("ALTER TABLE transactions MODIFY COLUMN type ENUM('buy','sell','deposit','reward','payout')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('positions', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'market_id']);
        });

        Schema::table('positions', function (Blueprint $table) {
            $table->integer('shares')->change();
        });

        Schema::table('markets', function (Blueprint $table) {
            $table->integer('pool_yes')->change();
            $table->integer('pool_no')->change();
            $table->integer('current_price_yes')->change();
            $table->integer('current_price_no')->change();
        });

        DB::statement("ALTER TABLE transactions MODIFY COLUMN type ENUM('buy','sell','deposit','reward')");
    }
};
