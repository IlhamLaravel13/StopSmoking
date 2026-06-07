<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('smoking_statistics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->integer('total_detections')->default(0);
            $table->integer('total_duration_minutes')->default(0);
            $table->enum('period', ['daily', 'weekly', 'monthly']);
            $table->date('period_date');
            $table->timestamps();

            $table->unique(['user_id', 'period', 'period_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('smoking_statistics');
    }
};
