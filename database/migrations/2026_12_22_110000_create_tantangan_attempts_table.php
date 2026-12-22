<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tantangan_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->uuid('submission');
            $table->unsignedTinyInteger('initial_correct');
            $table->unsignedTinyInteger('follow_correct');
            $table->unsignedTinyInteger('confident_errors');
            $table->timestamps();
            $table->unique(['user_id', 'submission']);
            $table->index(['user_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tantangan_attempts');
    }
};
