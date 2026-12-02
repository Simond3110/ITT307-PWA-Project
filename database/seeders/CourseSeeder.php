<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['code' => 'ITT101', 'title' => 'Intro to IT', 'description' => 'Basic concepts of information technology.', 'prerequisites' => 'None', 'credits' => 3],
            ['code' => 'ITT202', 'title' => 'Web Development', 'description' => 'HTML, CSS, and JavaScript fundamentals.', 'prerequisites' => 'ITT101', 'credits' => 3],
            ['code' => 'ITT307', 'title' => 'Internet Authoring II', 'description' => 'Advanced web apps and Laravel.', 'prerequisites' => 'ITT202', 'credits' => 3],
            ['code' => 'CMP101', 'title' => 'Intro to Programming', 'description' => 'Logic and basic Python.', 'prerequisites' => 'None', 'credits' => 3],
            ['code' => 'CMP201', 'title' => 'Data Structures', 'description' => 'Arrays, trees, and graphs.', 'prerequisites' => 'CMP101', 'credits' => 3],
            ['code' => 'NET101', 'title' => 'Networking Basics', 'description' => 'IP addressing and routing.', 'prerequisites' => 'None', 'credits' => 3],
            ['code' => 'DBS101', 'title' => 'Database Systems', 'description' => 'SQL and relational models.', 'prerequisites' => 'CMP101', 'credits' => 3],
            ['code' => 'SEC201', 'title' => 'Cybersecurity', 'description' => 'Threats and mitigation.', 'prerequisites' => 'NET101', 'credits' => 3],
            ['code' => 'PRJ301', 'title' => 'Capstone Project', 'description' => 'Final year group project.', 'prerequisites' => 'ITT307', 'credits' => 6],
            ['code' => 'MTH101', 'title' => 'Discrete Math', 'description' => 'Logic and set theory.', 'prerequisites' => 'None', 'credits' => 3],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}