<?php

require_once 'vendor/autoload.php';

use App\Threads\Student\InMemoryStudentRepository;
use App\Threads\Image\ImageResizer;
use parallel\Runtime;

$repository = new InMemoryStudentRepository();
$studentList = $repository->all();

$studentChunks = array_chunk($studentList, ceil(count($studentList) / 8));

$runtimes = [];
foreach ($studentChunks as $i => $chunk) {
    $runtimes[$i] = new Runtime(__DIR__ . '/vendor/autoload.php');

    $runtimes[$i]->run(function () use ($chunk) {
        $resizer = new ImageResizer();
        foreach ($chunk as $student) {
            echo 'Resizing profile picture for ' . $student->fullName() . '...' . PHP_EOL;
            $resizer->resize($student->profilePicturePath());
            echo 'Done ' . $student->fullName() . PHP_EOL;
        }
    });
}

