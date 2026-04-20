<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Program;
use App\Models\Subject;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'account_type' => 'admin',
            'created_by' => 1,
        ]);

        // Create sample programs
        Program::create([
            'code' => 'BSA',
            'title' => 'Bachelor of Science in Accountancy',
            'years' => 4,
        ]);

        Program::create([
            'code' => 'BSCE',
            'title' => 'Bachelor of Science in Civil Engineering',
            'years' => 4,
        ]);

        Program::create([
            'code' => 'BSPSY',
            'title' => 'Bachelor of Science in Psychology',
            'years' => 3,
        ]);

        Program::create([
            'code' => 'BSCS',
            'title' => 'Bachelor of Science in Computer Science',
            'years' => 4,
        ]);

        Program::create([
            'code' => 'BSIT',
            'title' => 'Bachelor of Science in Information Technology',
            'years' => 4,
        ]);

        // Create sample subjects
        Subject::create([
            'code' => 'CS 1130',
            'title' => 'Introduction to Computing',
            'unit' => 3,
        ]);

        Subject::create([
            'code' => 'Philo 1000',
            'title' => 'Philosophy',
            'unit' => 3,
        ]);

        Subject::create([
            'code' => 'PE 1114',
            'title' => 'Path-Fit I',
            'unit' => 2,
        ]);

        Subject::create([
            'code' => 'CS 1232',
            'title' => 'Discrete Structures 1',
            'unit' => 3,
        ]);

        Subject::create([
            'code' => 'CS 4155',
            'title' => 'CS Elective 3',
            'unit' => 3,
        ]);
    }
}

