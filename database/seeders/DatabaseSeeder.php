<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Users ──────────────────────────────────────────────
        DB::table('users')->insert([
            ['name' => 'Admin User',    'email' => 'admin@lms.com',   'password' => Hash::make('password'), 'role_id' => 1,   'points' => 0,   'created_at' => now()],
            ['name' => 'Sarah Teacher', 'email' => 'teacher@lms.com', 'password' => Hash::make('password'), 'role_id' => 2, 'points' => 0,   'created_at' => now()],
            ['name' => 'Ali Student',   'email' => 'student@lms.com', 'password' => Hash::make('password'), 'role_id' => 3, 'points' => 120, 'created_at' => now()],
        ]);

        // ── Grades ─────────────────────────────────────────────
        $gradeNames = [
            1 => 'الصف الأول', 2 => 'الصف الثاني', 3 => 'الصف الثالث',
            4 => 'الصف الرابع', 5 => 'الصف الخامس', 6 => 'الصف السادس',
            7 => 'الصف السابع', 8 => 'الصف الثامن', 9 => 'الصف التاسع',
            10 => 'الصف العاشر', 11 => 'الصف الحادي عشر', 12 => 'الصف الثاني عشر'
        ];
        
        for ($i = 1; $i <= 9; $i++) {
            DB::table('grades')->insert([
                'name'         => $gradeNames[$i] ?? "الصف $i",
                'order_number' => $i,
                'description'  => "منهج " . ($gradeNames[$i] ?? "الصف $i"),
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }

        // ── Subjects for Grade 5 ───────────────────────────────
        $subjects = [
            ['name' => 'رياضيات', 'icon' => '📐', 'color' => '#4F46E5', 'grade_id' => 5],
            ['name' => 'علوم',     'icon' => '🔬', 'color' => '#059669', 'grade_id' => 5],
            ['name' => 'انجليزي',     'icon' => '📖', 'color' => '#DC2626', 'grade_id' => 5],
            ['name' => 'عربي',      'icon' => '✍️', 'color' => '#D97706', 'grade_id' => 5],
            ['name' => 'تاريخ',     'icon' => '🏛️', 'color' => '#7C3AED', 'grade_id' => 5],
        ];
        foreach ($subjects as $s) {
            DB::table('subjects')->insert(array_merge($s, ['created_at' => now(), 'updated_at' => now()]));
        }

        // ── Subjects for Grade 1 ───────────────────────────────
        DB::table('subjects')->insert([
            ['name' => 'رياضيات', 'icon' => '📐', 'color' => '#4F46E5', 'grade_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'عربي',      'icon' => '✍️', 'color' => '#D97706', 'grade_id' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ── Lessons for Grade 5 / Mathematics (subject_id = 1) ─
        $lessons = [
            ['title' => 'Introduction to Fractions',      'description' => 'Learn what fractions are and how they work.',             'order_number' => 1, 'is_published' => true],
            ['title' => 'Adding & Subtracting Fractions', 'description' => 'Practice adding and subtracting like and unlike fractions.', 'order_number' => 2, 'is_published' => true],
            ['title' => 'Multiplying Fractions',          'description' => 'Understand the concept of multiplying fractions.',          'order_number' => 3, 'is_published' => true],
            ['title' => 'Geometry Basics',                'description' => 'Shapes, angles, and area calculations.',                    'order_number' => 4, 'is_published' => true],
        ];
        foreach ($lessons as $l) {
            DB::table('lessons')->insert(array_merge($l, [
                'subject_id' => 1, 'created_by' => 2, 'deadline' => now()->addDays(30), 'created_at' => now(), 'updated_at' => now(),
            ]));
        }

        // ── Tasks for Lesson 1: Introduction to Fractions ──────
        $tasks = [
            ['lesson_id' => 1, 'title' => 'Watch: What Are Fractions?',      'type' => 'video', 'content' => 'https://www.youtube.com/embed/n0FZhQ_GkKw', 'order_number' => 1, 'points' => 10],
            ['lesson_id' => 1, 'title' => 'Read: Fractions PDF Worksheet',   'type' => 'pdf',   'content' => 'https://www.w3.org/WAI/WCAG21/Techniques/pdf/PDF1/table.pdf', 'order_number' => 2, 'points' => 10],
            ['lesson_id' => 1, 'title' => 'Explore: Khan Academy Fractions', 'type' => 'link',  'content' => 'https://www.khanacademy.org/math/cc-third-grade-math/fractions-3rd', 'order_number' => 3, 'points' => 10],
            ['lesson_id' => 1, 'title' => 'Quiz: Fractions Knowledge Check', 'type' => 'quiz',  'content' => null, 'order_number' => 4, 'points' => 20],
        ];
        foreach ($tasks as $t) {
            DB::table('tasks')->insert(array_merge($t, ['description' => 'Complete this task to progress.', 'created_at' => now(), 'updated_at' => now()]));
        }

        // ── Tasks for Lesson 2 ─────────────────────────────────
        DB::table('tasks')->insert([
            ['lesson_id' => 2, 'title' => 'Watch: Adding Fractions',    'type' => 'video', 'content' => 'https://www.youtube.com/embed/52ZlXsFJULI', 'order_number' => 1, 'points' => 10, 'description' => 'Complete this task.', 'created_at' => now(), 'updated_at' => now()],
            ['lesson_id' => 2, 'title' => 'Quiz: Addition of Fractions', 'type' => 'quiz',  'content' => null, 'order_number' => 2, 'points' => 20, 'description' => 'Complete this task.', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ── Quiz Questions & Answers (Task 4 = Fractions Quiz) ─
        $questions = [
            ['task_id' => 4, 'question' => 'What is the numerator in the fraction 3/5?',          'order_number' => 1],
            ['task_id' => 4, 'question' => 'Which fraction is equivalent to 1/2?',                 'order_number' => 2],
            ['task_id' => 4, 'question' => 'What does the denominator of a fraction represent?',   'order_number' => 3],
        ];
        foreach ($questions as $q) {
            DB::table('quiz_questions')->insert(array_merge($q, ['created_at' => now(), 'updated_at' => now()]));
        }

        // Answers for Q1
        DB::table('quiz_answers')->insert([
            ['question_id' => 1, 'answer' => '3',  'is_correct' => true,  'created_at' => now(), 'updated_at' => now()],
            ['question_id' => 1, 'answer' => '5',  'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => 1, 'answer' => '2',  'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => 1, 'answer' => '8',  'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);
        // Answers for Q2
        DB::table('quiz_answers')->insert([
            ['question_id' => 2, 'answer' => '2/4', 'is_correct' => true,  'created_at' => now(), 'updated_at' => now()],
            ['question_id' => 2, 'answer' => '1/3', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => 2, 'answer' => '3/5', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => 2, 'answer' => '2/3', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);
        // Answers for Q3
        DB::table('quiz_answers')->insert([
            ['question_id' => 3, 'answer' => 'The total number of equal parts', 'is_correct' => true,  'created_at' => now(), 'updated_at' => now()],
            ['question_id' => 3, 'answer' => 'How many parts are taken',        'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => 3, 'answer' => 'The whole number value',          'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => 3, 'answer' => 'None of the above',               'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ── Sample task progress for student (user_id=3) ───────
        DB::table('task_progress')->insert([
            ['user_id' => 3, 'task_id' => 1, 'status' => 'completed', 'completed_at' => now()->subDays(3), 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 3, 'task_id' => 2, 'status' => 'completed', 'completed_at' => now()->subDays(2), 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 3, 'task_id' => 3, 'status' => 'completed', 'completed_at' => now()->subDays(1), 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ── Badges ─────────────────────────────────────────────
        DB::table('badges')->insert([
            ['name' => 'First Step',     'description' => 'Completed your first task!',    'icon' => '⭐', 'required_lessons' => 0,  'required_points' => 10,  'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Quick Learner',  'description' => 'Completed 5 lessons!',          'icon' => '🚀', 'required_lessons' => 5,  'required_points' => 0,   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Knowledge Star', 'description' => 'Earned 100 points!',            'icon' => '🌟', 'required_lessons' => 0,  'required_points' => 100, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Scholar',        'description' => 'Completed 10 lessons!',         'icon' => '🎓', 'required_lessons' => 10, 'required_points' => 0,   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Quiz Master',    'description' => 'Passed 5 quizzes perfectly!',   'icon' => '🏆', 'required_lessons' => 0,  'required_points' => 200, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
