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
        Schema::table('profiles', function (Blueprint $table) {
            $table->decimal('cigarette_price_per_pack', 12, 2)->nullable()->default(36000);
            $table->integer('cigarettes_per_pack')->nullable()->default(12);
            $table->decimal('monthly_budget', 12, 2)->nullable()->default(500000);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn(['cigarette_price_per_pack', 'cigarettes_per_pack', 'monthly_budget']);
        });
    }
};
