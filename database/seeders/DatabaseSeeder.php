<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\Course;
use App\Models\CourseSession;
use App\Models\Enrollment;
use App\Models\Role;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $adminRole = Role::create(['name' => 'admin']);
        $teacherRole = Role::create(['name' => 'teacher']);
        $studentRole = Role::create(['name' => 'student']);

        // 2. Users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role_id' => $adminRole->id,
            'email_verified_at' => now(),
        ]);

        $teacher1User = User::create([
            'name' => 'Ali Teacher',
            'email' => 'teacher1@test.com',
            'password' => Hash::make('password123'),
            'role_id' => $teacherRole->id,
            'email_verified_at' => now(),
        ]);
        $teacher1 = Teacher::create(['user_id' => $teacher1User->id, 'bio' => 'مدرس برنامه‌نویسی وب']);

        $teacher2User = User::create([
            'name' => 'Sara Teacher',
            'email' => 'teacher2@test.com',
            'password' => Hash::make('password123'),
            'role_id' => $teacherRole->id,
            'email_verified_at' => now(),
        ]);
        $teacher2 = Teacher::create(['user_id' => $teacher2User->id, 'bio' => 'مدرس یادگیری ماشین']);

        $students = collect(range(1, 5))->map(function ($i) use ($studentRole) {
            return User::create([
                'name' => "Student $i",
                'email' => "student{$i}@test.com",
                'password' => Hash::make('password123'),
                'role_id' => $studentRole->id,
                'email_verified_at' => now(),
            ]);
        });

        // 3. Courses (teacher_id اکنون به جدول teachers اشاره می‌کند)
        $course1 = Course::create([
            'teacher_id' => $teacher1->id,
            'title' => 'آموزش لاراول از صفر',
            'description' => 'یک دوره‌ی کامل برای یادگیری فریم‌ورک لاراول',
            'price' => 150000,
            'cover_image' => 'covers/placeholder-laravel.jpg',
        ]);

        $course2 = Course::create([
            'teacher_id' => $teacher1->id,
            'title' => 'آموزش پایتون مقدماتی',
            'description' => 'شروع برنامه‌نویسی با پایتون',
            'price' => 90000,
            'cover_image' => 'covers/placeholder-python.jpg',
        ]);

        $course3 = Course::create([
            'teacher_id' => $teacher2->id,
            'title' => 'یادگیری ماشین مقدماتی',
            'description' => 'مفاهیم پایه‌ی یادگیری ماشین و پیاده‌سازی با Python',
            'price' => 250000,
            'cover_image' => 'covers/placeholder-ml.jpg',
        ]);

        // 4. Chapters + Sessions + Attachments (for each course)
        foreach ([$course1, $course2, $course3] as $course) {
            for ($c = 1; $c <= 3; $c++) {
                $chapter = Chapter::create([
                    'course_id' => $course->id,
                    'title' => "فصل {$c}",
                    'order' => $c,
                ]);

                for ($s = 1; $s <= 3; $s++) {
                    $session = CourseSession::create([
                        'chapter_id' => $chapter->id,
                        'title' => "جلسه {$s}",
                        'description' => "توضیحات جلسه {$s} از فصل {$c}",
                        'order' => $s,
                    ]);

                    $session->attachments()->create([
                        'file_path' => "attachments/course{$course->id}/chapter{$c}/session{$s}.mp4",
                        'type' => 'video',
                        'extension' => 'mp4',
                        'mime_type' => 'video/mp4',
                        'size' => 10485760, // 10MB نمونه
                    ]);
                }
            }
        }

        // 5. Enrollments (students enrolled in courses)
        Enrollment::create(['user_id' => $students[0]->id, 'course_id' => $course1->id]);
        Enrollment::create(['user_id' => $students[1]->id, 'course_id' => $course1->id]);
        Enrollment::create(['user_id' => $students[2]->id, 'course_id' => $course1->id]);
        Enrollment::create(['user_id' => $students[0]->id, 'course_id' => $course2->id]);
        Enrollment::create(['user_id' => $students[3]->id, 'course_id' => $course3->id]);
        Enrollment::create(['user_id' => $students[4]->id, 'course_id' => $course3->id]);

        $this->command->info('Seeding completed successfully.');
    }
}
