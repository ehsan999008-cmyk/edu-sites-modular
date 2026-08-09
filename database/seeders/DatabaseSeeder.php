<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\User\Database\Seeders\UserDatabaseSeeder;
use Modules\Course\Database\Seeders\CourseDatabaseSeeder;
use Modules\Files\Database\Seeders\FilesDatabaseSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserDatabaseSeeder::class,
            CourseDatabaseSeeder::class,
            FilesDatabaseSeeder::class,
        ]);
    }
}
