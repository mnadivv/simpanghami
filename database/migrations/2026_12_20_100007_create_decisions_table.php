<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('decisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('simulation_attempt_id')->constrained('simulation_attempts');
            $table->foreignId('scenario_id')->constrained('scenarios');
            $table->foreignId('choice_id');
            $table->foreignId('evidence_id');
            $table->foreign(['choice_id', 'scenario_id'], 'decision_choice_fk')
                ->references(['id', 'scenario_id'])->on('choices');
            $table->foreign(['evidence_id', 'scenario_id'], 'decision_evidence_fk')
                ->references(['id', 'scenario_id'])->on('evidences');
            $table->unsignedTinyInteger('confidence_level');
            $table->boolean('action_score');
            $table->boolean('evidence_score');
            $table->unsignedInteger('step_number');
            $table->unique(['simulation_attempt_id', 'step_number']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('decisions');
    }
};
