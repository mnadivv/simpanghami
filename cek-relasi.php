<?php

if (PHP_SAPI !== 'cli') {
    exit;
}

require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$checks = [
    \App\Models\User::class => ['simulationAttempts', 'assessmentAttempts', 'recommendations'],
    \App\Models\Competency::class => ['missions', 'scenarios', 'questions', 'recommendations'],
    \App\Models\Mission::class => ['competency', 'scenarios', 'simulationAttempts', 'recommendations'],
    \App\Models\Scenario::class => ['mission', 'competency', 'choices', 'incomingChoices', 'evidences', 'currentAttempts', 'decisions'],
    \App\Models\Choice::class => ['scenario', 'nextScenario', 'decisions'],
    \App\Models\Evidence::class => ['scenario', 'decisions'],
    \App\Models\SimulationAttempt::class => ['user', 'mission', 'currentScenario', 'decisions'],
    \App\Models\Decision::class => ['simulationAttempt', 'scenario', 'choice', 'evidence'],
    \App\Models\Question::class => ['competency', 'questionOptions', 'assessmentAnswers'],
    \App\Models\QuestionOption::class => ['question', 'assessmentAnswers'],
    \App\Models\AssessmentAttempt::class => ['user', 'assessmentAnswers'],
    \App\Models\AssessmentAnswer::class => ['assessmentAttempt', 'question', 'questionOption'],
    \App\Models\Recommendation::class => ['user', 'mission', 'competency'],
];

$count = 0;
foreach ($checks as $class => $methods) {
    $model = new $class();
    $model->newQuery()->select('id')->limit(1)->get();
    foreach ($methods as $method) {
        if (!method_exists($model, $method)) {
            throw new RuntimeException("Metode {$class}::{$method} belum tersedia. Periksa trait di User.php.");
        }
        $relation = $model->$method();
        $column = $relation->getForeignKeyName();
        $owner = $relation instanceof \Illuminate\Database\Eloquent\Relations\BelongsTo
            ? $model : $relation->getRelated();
        if (!\Illuminate\Support\Facades\Schema::hasColumn($owner->getTable(), $column)) {
            throw new RuntimeException("Kolom {$column} tidak ditemukan pada {$owner->getTable()}.");
        }
        $relation->getQuery()->limit(1)->get();
        $count++;
    }
    echo "OK  ".$model->getTable().PHP_EOL;
}
echo "Struktur terverifikasi: ".count($checks)." model, {$count} relasi.".PHP_EOL;
echo "Jumlah kompetensi: ".\App\Models\Competency::count().PHP_EOL;
