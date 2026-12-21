<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_attempt_id')->constrained('assessment_attempts');
            $table->foreignId('question_id')->constrained('questions');
            $table->foreignId('question_option_id');
            $table->foreign(['question_option_id', 'question_id'], 'answer_option_fk')
                ->references(['id', 'question_id'])->on('question_options');
            $table->boolean('is_correct');
            $table->unique(['assessment_attempt_id', 'question_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_answers');
    }
};
