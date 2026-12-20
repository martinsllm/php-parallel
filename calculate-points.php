<?php

require_once 'vendor/autoload.php';

use App\Threads\Student\InMemoryStudentRepository;
use App\Threads\Activity\Activity;
use parallel\Runtime;
use parallel\Future;

$repository = new InMemoryStudentRepository();
$studentList = $repository->all();

$runtimes = [];
$futures = [];

foreach ($studentList as $i => $student) {
    $activities = $repository->activitiesInADay($student);

    $runtimes[$i] = new Runtime(__DIR__ . '/vendor/autoload.php');
    
    $futures[$i] = $runtimes[$i]->run(function() use ($activities, $student) {
        $points = array_reduce($activities, fn (int $total, Activity $activity) => $activity->points() + $total, 0);
        
        echo $student->fullName() . ' has ' . $points . ' points today' . PHP_EOL;

        return $points;
    });
}

$totalPoints = array_reduce($futures, fn (int $total, Future $future) => $future->value() + $total, 0);

printf('We have %d points today%s', $totalPoints, PHP_EOL);