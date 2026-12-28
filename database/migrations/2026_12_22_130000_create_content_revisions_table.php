<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sh_content_revisions', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 32);
            $table->unsignedBigInteger('record_id');
            $table->unsignedBigInteger('editor_id');
            $table->longText('before_json');
            $table->longText('after_json');
            $table->timestamp('created_at');
            $table->index(['kind', 'record_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sh_content_revisions');
    }
};
