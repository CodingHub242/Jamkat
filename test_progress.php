<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$enrollment = App\Models\TrainingEnrollment::first();
if ($enrollment) {
    echo 'Enrollment ID: ' . $enrollment->id . PHP_EOL;
    echo 'Progress count: ' . $enrollment->progress->count() . PHP_EOL;
    echo 'Completed: ' . $enrollment->progress()->where('is_completed', true)->count() . PHP_EOL;
    echo 'Progress %: ' . $enrollment->progress_percentage . PHP_EOL;
} else {
    echo 'No enrollments found';
}