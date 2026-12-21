<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('choices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scenario_id')->constrained('scenarios');
            $table->foreignId('next_scenario_id')->nullable()->constrained('scenarios');
            $table->text('choice_text');
            $table->boolean('is_correct');
            $table->text('consequence');
            $table->text('explanation');
            $table->unique(['id', 'scenario_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('choices');
    }
};
