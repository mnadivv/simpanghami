<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detective_chats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('detective_case_id')->constrained()->cascadeOnDelete();
            $table->string('contact');
            $table->timestamps();
            $table->unique('detective_case_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detective_chats');
    }
};
