<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detective_cases', function (Blueprint $table) {
            $table->json('finding_options')->nullable()->after('finding_pattern');
        });
    }

    public function down(): void
    {
        Schema::table('detective_cases', function (Blueprint $table) {
            $table->dropColumn('finding_options');
        });
    }
};
