<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->integer('score');
            $table->date('date');
            $table->enum('trend', ['up', 'down', 'stable']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_scores');
    }
};
