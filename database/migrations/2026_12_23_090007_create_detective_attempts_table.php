<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detective_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('detective_case_id')->constrained()->cascadeOnDelete();
            $table->enum('verdict', ['fact', 'hoax']);
            $table->text('finding');
            $table->unsignedTinyInteger('score');
            $table->timestamp('completed_at')->useCurrent();
            $table->timestamps();
            $table->index(['user_id', 'detective_case_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detective_attempts');
    }
};
