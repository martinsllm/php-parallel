<?php

require_once 'vendor/autoload.php';

use App\Threads\Student\InMemoryStudentRepository;
use App\Threads\Activity\Activity;
use parallel\Runtime;

$repository = new InMemoryStudentRepository();
$studentList = $repository->all();

$totalPoints = 0;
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

foreach ($futures as $future) {
    $totalPoints += $future->value();
}

printf('We have %d points today%s', $totalPoints, PHP_EOL);