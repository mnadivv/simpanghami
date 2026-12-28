<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detective_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('detective_case_id')->constrained()->cascadeOnDelete();
            $table->string('match_pattern');
            $table->string('title');
            $table->text('body');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['detective_case_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detective_sources');
    }
};
