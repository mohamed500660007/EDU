<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Stage;
use App\Models\Grade;
use App\Models\Subject;
use Illuminate\Support\Str;

class StagesGradesSubjectsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure that Stage, Grade, and Subject models exist and are correctly configured.
        // Their namespaces are assumed to be App\Models\Stage, App\Models\Grade, App\Models\Subject

        // 1. Seed Stages
        $primaryStage = Stage::firstOrCreate(
            ['slug' => Str::slug('ابتدائي')],
            [
                'name' => 'ابتدائي',
                'description' => 'المرحلة الابتدائية',
                'is_active' => true,
            ]
        );

        $middleStage = Stage::firstOrCreate(
            ['slug' => Str::slug('إعدادي')],
            [
                'name' => 'إعدادي',
                'description' => 'المرحلة الإعدادية',
                'is_active' => true,
            ]
        );

        $secondaryStage = Stage::firstOrCreate(
            ['slug' => Str::slug('ثانوي')],
            [
                'name' => 'ثانوي',
                'description' => 'المرحلة الثانوية',
                'is_active' => true,
            ]
        );

        // 2. Seed Grades for Primary Stage
        $gradesPrimary = [
            ['name' => 'الصف الأول الابتدائي',],
            ['name' => 'الصف الثاني الابتدائي'],
            ['name' => 'الصف الثالث الابتدائي'],
            ['name' => 'الصف الرابع الابتدائي'],
            ['name' => 'الصف الخامس الابتدائي'],
            ['name' => 'الصف السادس الابتدائي'],
        ];

        foreach ($gradesPrimary as $gradeData) {
            $grade = Grade::firstOrCreate(
                ['stage_id' => $primaryStage->id, 'slug' => Str::slug($gradeData['name'])],
                array_merge($gradeData, ['stage_id' => $primaryStage->id, 'description' => $gradeData['name'], 'is_active' => true])
            );

            // 3. Seed Subjects for Primary Grades (example for Math and Arabic)
            Subject::firstOrCreate(
                ['grade_id' => $grade->id, 'slug' => Str::slug($gradeData['name'] . ' الرياضيات')],
                ['name' => 'الرياضيات', 'grade_id' => $grade->id, 'description' => 'مادة الرياضيات', 'is_active' => true]
            );
            Subject::firstOrCreate(
                ['grade_id' => $grade->id, 'slug' => Str::slug($gradeData['name'] . ' اللغة العربية')],
                ['name' => 'اللغة العربية', 'grade_id' => $grade->id, 'description' => 'مادة اللغة العربية', 'is_active' => true]
            );
        }

        // 2. Seed Grades for Middle Stage
        $gradesMiddle = [
            ['name' => 'الصف الأول الإعدادي'],
            ['name' => 'الصف الثاني الإعدادي'],
            ['name' => 'الصف الثالث الإعدادي'],
        ];

        foreach ($gradesMiddle as $gradeData) {
            $grade = Grade::firstOrCreate(
                ['stage_id' => $middleStage->id, 'slug' => Str::slug($gradeData['name'])],
                array_merge($gradeData, ['stage_id' => $middleStage->id, 'description' => $gradeData['name'], 'is_active' => true])
            );

            // 3. Seed Subjects for Middle Grades (example for Math and Science)
            Subject::firstOrCreate(
                ['grade_id' => $grade->id, 'slug' => Str::slug($gradeData['name'] . ' الرياضيات')],
                ['name' => 'الرياضيات', 'grade_id' => $grade->id, 'description' => 'مادة الرياضيات', 'is_active' => true]
            );
            Subject::firstOrCreate(
                ['grade_id' => $grade->id, 'slug' => Str::slug($gradeData['name'] . ' العلوم')],
                ['name' => 'العلوم', 'grade_id' => $grade->id, 'description' => 'مادة العلوم', 'is_active' => true]
            );
        }

        // 2. Seed Grades for Secondary Stage
        $gradesSecondary = [
            ['name' => 'الصف الأول الثانوي' ],
            ['name' => 'الصف الثاني الثانوي'],
            ['name' => 'الصف الثالث الثانوي'],
        ];

        foreach ($gradesSecondary as $gradeData) {
            $grade = Grade::firstOrCreate(
                ['stage_id' => $secondaryStage->id, 'slug' => Str::slug($gradeData['name'])],
                array_merge($gradeData, ['stage_id' => $secondaryStage->id, 'description' => $gradeData['name'], 'is_active' => true])
            );

            // 3. Seed Subjects for Secondary Grades (example for Physics and Chemistry)
            Subject::firstOrCreate(
                ['grade_id' => $grade->id, 'slug' => Str::slug($gradeData['name'] . ' الفيزياء')],
                ['name' => 'الفيزياء', 'grade_id' => $grade->id, 'description' => 'مادة الفيزياء', 'is_active' => true]
            );
            Subject::firstOrCreate(
                ['grade_id' => $grade->id, 'slug' => Str::slug($gradeData['name'] . ' الكيمياء')],
                ['name' => 'الكيمياء', 'grade_id' => $grade->id, 'description' => 'مادة الكيمياء', 'is_active' => true]
            );
        }
    }
}