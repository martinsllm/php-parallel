<?php

require_once 'vendor/autoload.php';

use App\Threads\Student\InMemoryStudentRepository;
use App\Threads\Image\ImageResizer;
use parallel\Runtime;

$repository = new InMemoryStudentRepository();
$studentList = $repository->all();

$runtimes = [];
foreach ($studentList as $i => $student) {
    $runtimes[$i] = new Runtime(__DIR__ . '/vendor/autoload.php');

    $runtimes[$i]->run(function () use ($student) {
        echo 'Resizing profile picture for ' . $student->fullName() . '...' . PHP_EOL;
        (new ImageResizer())->resize($student->profilePicturePath());
        echo 'Done ' . $student->fullName() . PHP_EOL;
    });
}

