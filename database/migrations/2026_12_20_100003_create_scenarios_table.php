<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scenarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained('missions');
            $table->foreignId('competency_id')->constrained('competencies');
            $table->string('title');
            $table->text('content');
            $table->string('media')->nullable();
            $table->boolean('is_start')->default(false);
            $table->boolean('is_end')->default(false);
            $table->unique(['id', 'mission_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scenarios');
    }
};
