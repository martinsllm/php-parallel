<?php

namespace App\Threads\Student;

use App\Threads\Activity\Activity;

interface StudentRepository
{
    public function all(): array;

    public function activitiesInADay(Student $student): array;
}