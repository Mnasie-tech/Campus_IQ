<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\AssistantQuestion;
use App\Models\Club;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Dr. Selam Girma',
            'email' => 'admin@campusiq.app',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);
        StudentProfile::create([
            'user_id' => $admin->id,
            'student_id' => 'STAFF-0001',
            'department' => "Registrar's Office",
        ]);

        $student = User::create([
            'name' => 'Masresha Atalay',
            'email' => 'student@campusiq.app',
            'password' => Hash::make('student123'),
            'role' => 'student',
        ]);
        StudentProfile::create([
            'user_id' => $student->id,
            'student_id' => 'AAU/1044/15',
            'department' => 'Software Engineering',
            'year' => 3,
            'phone' => '+251 91 234 5678',
        ]);

        Announcement::create([
            'title' => 'Second Semester Registration Opens Monday',
            'content' => "Course registration for the second semester opens at 9:00 AM. Confirm your advisor's approval before selecting electives.",
            'posted_by' => $admin->id,
        ]);

        Club::create([
            'name' => 'CampusIQ Developers Club',
            'description' => 'A student club for anyone building side projects, open-source, or preparing for internships.',
            'category' => 'Technology',
            'meeting_day' => 'Wednesdays, 5:00 PM',
            'contact' => 'devclub@campusiq.app',
        ]);

        AssistantQuestion::create([
            'question' => 'How do I calculate my GPA?',
            'answer' => "Go to GPA Tools -> GPA Calculator. Enter each course's credit hours and grade, and CampusIQ works out your semester GPA instantly.",
            'category' => 'gpa',
        ]);
        AssistantQuestion::create([
            'question' => 'How do I upload study materials?',
            'answer' => 'Go to Study Materials -> Upload. Add a title, course name, and file. It appears as "pending" until an admin approves it.',
            'category' => 'material',
        ]);
    }
}
