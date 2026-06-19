<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Section;
use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class CourseQuestionsSeeder extends Seeder
{
    public function run()
    {
        $courses = [
            'CHM 102' => ['name' => 'Organic Chemistry II', 'color' => '#14b8a6', 'icon' => 'chm'],
            'PHY 102' => ['name' => 'General Physics II', 'color' => '#f59e0b', 'icon' => 'phy'],
            'MTH 102' => ['name' => 'General Mathematics II', 'color' => '#8b5cf6', 'icon' => 'mth'],
            'COS 102' => ['name' => 'Problem Solving & Algorithms', 'color' => '#06b6d4', 'icon' => 'cos'],
            'COS 104' => ['name' => 'Computer Hardware', 'color' => '#0ea5e9', 'icon' => 'cos'],
            'COS 106' => ['name' => 'Computer Applications', 'color' => '#3b82f6', 'icon' => 'cos'],
            'GNS 104' => ['name' => 'Use of English II', 'color' => '#10b981', 'icon' => 'gns'],
        ];

        $dataPath = database_path('seeders/data');
        if (!File::exists($dataPath)) {
            $this->command->warn("No data directory found at $dataPath");
            return;
        }

        foreach ($courses as $code => $info) {
            $cat = Category::firstOrCreate(
                ['course_code' => $code],
                ['name' => $info['name'], 'color' => $info['color'], 'icon' => $info['icon']]
            );

            $jsonFile = $dataPath . '/' . str_replace(' ', '', $code) . '.json';
            if (!File::exists($jsonFile)) {
                $this->command->warn("Missing JSON for $code");
                continue;
            }

            $questions = json_decode(File::get($jsonFile), true);
            $count = 0;

            foreach ($questions as $q) {
                // Get or create section
                $section = Section::firstOrCreate(
                    ['category_id' => $cat->id, 'name' => $q['section']],
                    ['order' => 0] // simple ordering
                );

                Question::create([
                    'category_id' => $cat->id,
                    'section_id' => $section->id,
                    'question_text' => $q['question_text'],
                    'option_a' => $q['option_A'],
                    'option_b' => $q['option_B'],
                    'option_c' => $q['option_C'],
                    'option_d' => $q['option_D'],
                    'correct_answer' => $q['correct_answer'],
                    'explanation' => $q['explanation'] ?? null,
                    'difficulty' => $q['difficulty'],
                    'image_path' => $q['image_path'] ?? null,
                ]);
                $count++;
            }

            $cat->update(['question_count' => $count]);
            $this->command->info("Seeded $count questions for $code");
        }
    }
}
