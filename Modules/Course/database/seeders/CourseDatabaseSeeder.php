<?php

namespace Modules\Course\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Course\Models\Chapter;
use Modules\Course\Models\Course;
use Modules\Course\Models\CourseSession;
use Modules\Course\Models\Enrollment;
use Modules\User\Models\Teacher;
use Modules\User\Models\User;

class CourseDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $teacher1 = Teacher::whereHas('user', fn ($q) => $q->where('email', 'teacher1@test.com'))->first();
        $teacher2 = Teacher::whereHas('user', fn ($q) => $q->where('email', 'teacher2@test.com'))->first();

        if (!$teacher1 || !$teacher2) {
            $this->command->warn('Teacher ها یافت نشدند — اول UserDatabaseSeeder را اجرا کنید.');
            return;
        }

        $course1 = Course::firstOrCreate(
            ['title' => 'آموزش لاراول از صفر'],
            [
                'teacher_id' => $teacher1->id,
                'description' => 'یک دوره‌ی کامل برای یادگیری فریم‌ورک لاراول',
                'price' => 150000,
                'cover_image' => 'covers/placeholder-laravel.jpg',
            ]
        );

        $course2 = Course::firstOrCreate(
            ['title' => 'آموزش پایتون مقدماتی'],
            [
                'teacher_id' => $teacher1->id,
                'description' => 'شروع برنامه‌نویسی با پایتون',
                'price' => 90000,
                'cover_image' => 'covers/placeholder-python.jpg',
            ]
        );

        $course3 = Course::firstOrCreate(
            ['title' => 'یادگیری ماشین مقدماتی'],
            [
                'teacher_id' => $teacher2->id,
                'description' => 'مفاهیم پایه‌ی یادگیری ماشین و پیاده‌سازی با Python',
                'price' => 250000,
                'cover_image' => 'covers/placeholder-ml.jpg',
            ]
        );

        foreach ([$course1, $course2, $course3] as $course) {
            if ($course->chapters()->exists()) {
                continue;
            }

            for ($c = 1; $c <= 3; $c++) {
                $chapter = Chapter::create([
                    'course_id' => $course->id,
                    'title' => "فصل {$c}",
                    'order' => $c,
                ]);

                for ($s = 1; $s <= 3; $s++) {
                    CourseSession::create([
                        'chapter_id' => $chapter->id,
                        'title' => "جلسه {$s}",
                        'description' => "توضیحات جلسه {$s} از فصل {$c}",
                        'order' => $s,
                    ]);
                }
            }
        }

        $students = User::whereHas('role', fn ($q) => $q->where('name', 'student'))
            ->orderBy('id')
            ->get();

        if ($students->count() >= 5) {
            Enrollment::firstOrCreate(['user_id' => $students[0]->id, 'course_id' => $course1->id]);
            Enrollment::firstOrCreate(['user_id' => $students[1]->id, 'course_id' => $course1->id]);
            Enrollment::firstOrCreate(['user_id' => $students[2]->id, 'course_id' => $course1->id]);
            Enrollment::firstOrCreate(['user_id' => $students[0]->id, 'course_id' => $course2->id]);
            Enrollment::firstOrCreate(['user_id' => $students[3]->id, 'course_id' => $course3->id]);
            Enrollment::firstOrCreate(['user_id' => $students[4]->id, 'course_id' => $course3->id]);
        }

        $this->command->info('Course module seeded successfully.');
    }
}
