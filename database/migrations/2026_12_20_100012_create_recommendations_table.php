<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('mission_id')->constrained('missions');
            $table->foreignId('competency_id')->constrained('competencies');
            $table->text('reason');
            $table->decimal('priority_score', 5, 2);
            $table->enum('status', ['pending', 'completed', 'dismissed'])->default('pending');
            $table->index(['user_id', 'status']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommendations');
    }
};
