<?php

namespace Modules\User\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\User\Models\Role;
use Modules\User\Models\Teacher;
use Modules\User\Models\User;

class UserDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $teacherRole = Role::firstOrCreate(['name' => 'teacher']);
        $studentRole = Role::firstOrCreate(['name' => 'student']);

        User::firstOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password123'),
                'role_id' => $adminRole->id,
                'email_verified_at' => now(),
            ]
        );

        $teacher1User = User::firstOrCreate(
            ['email' => 'teacher1@test.com'],
            [
                'name' => 'Ali Teacher',
                'password' => Hash::make('password123'),
                'role_id' => $teacherRole->id,
                'email_verified_at' => now(),
            ]
        );
        Teacher::firstOrCreate(
            ['user_id' => $teacher1User->id],
            ['bio' => 'مدرس برنامه‌نویسی وب']
        );

        $teacher2User = User::firstOrCreate(
            ['email' => 'teacher2@test.com'],
            [
                'name' => 'Sara Teacher',
                'password' => Hash::make('password123'),
                'role_id' => $teacherRole->id,
                'email_verified_at' => now(),
            ]
        );
        Teacher::firstOrCreate(
            ['user_id' => $teacher2User->id],
            ['bio' => 'مدرس یادگیری ماشین']
        );

        foreach (range(1, 5) as $i) {
            User::firstOrCreate(
                ['email' => "student{$i}@test.com"],
                [
                    'name' => "Student {$i}",
                    'password' => Hash::make('password123'),
                    'role_id' => $studentRole->id,
                    'email_verified_at' => now(),
                ]
            );
        }

        $this->command->info('User module seeded successfully.');
    }
}
