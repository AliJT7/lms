<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Grade;
use App\Models\Subject;

class CoreSubjectsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $coreSubjects = [
            'رياضيات',
            'عربي',
            'تربيه اسلاميه',
            'تكنولوجيا',
            'تاريخ',
            'جغرافيا',
            'انجليزي',
            'علوم',
        ];

        // Ensure we have Class 1 to Class 12
        for ($i = 1; $i <= 12; $i++) {
            $grade = Grade::firstOrCreate(
                ['order_number' => $i],
                ['name' => 'Class ' . $i]
            );

            foreach ($coreSubjects as $subjectName) {
                Subject::firstOrCreate([
                    'grade_id' => $grade->id,
                    'name'     => $subjectName
                ]);
            }
        }
    }
}
