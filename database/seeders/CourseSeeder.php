<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            [
                'name'       => 'Ajax Praktis',
                'code'       => 'AJX-01',
                'status'     => 'open',
                'price'      => 300000,
                'quota'      => 20,
                'start_date' => '2026-11-20',
                'icon'       => 'bi-lightning-charge',
            ],
            [
                'name'       => 'Blade Template Lanjutan',
                'code'       => 'BLD-01',
                'status'     => 'open',
                'price'      => 300000,
                'quota'      => 20,
                'start_date' => '2026-11-09',
                'icon'       => 'bi-palette',
            ],
            [
                'name'       => 'Bootstrap Dasar',
                'code'       => 'BST-01',
                'status'     => 'open',
                'price'      => 225000,
                'quota'      => 30,
                'start_date' => '2026-11-24',
                'icon'       => 'bi-bootstrap',
            ],
            [
                'name'       => 'Database Review',
                'code'       => 'DB-03',
                'status'     => 'closed',
                'price'      => 350000,
                'quota'      => 20,
                'start_date' => '2026-11-07',
                'icon'       => 'bi-database',
            ],
            [
                'name'       => 'Eloquent Relations',
                'code'       => 'ELQ-01',
                'status'     => 'draft',
                'price'      => 400000,
                'quota'      => 20,
                'start_date' => '2026-11-11',
                'icon'       => 'bi-diagram-3',
            ],
            [
                'name'       => 'Git dan GitHub',
                'code'       => 'GIT-01',
                'status'     => 'open',
                'price'      => 200000,
                'quota'      => 30,
                'start_date' => '2026-11-26',
                'icon'       => 'bi-git',
            ],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}