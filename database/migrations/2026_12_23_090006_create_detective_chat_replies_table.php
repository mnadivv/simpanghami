<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detective_chat_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('detective_chat_id')->constrained('detective_chats')->cascadeOnDelete();
            $table->string('match_pattern');
            $table->text('answer');
            $table->boolean('is_fallback')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['detective_chat_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detective_chat_replies');
    }
};
