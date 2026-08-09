<?php

namespace Modules\Files\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Course\Models\CourseSession;
use Modules\Files\Models\Attachment;

class FilesDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $sessions = CourseSession::doesntHave('attachments')->get();

        foreach ($sessions as $session) {
            Attachment::create([
                'session_id' => $session->id,
                'file_path' => "attachments/sample/session{$session->id}.mp4",
                'type' => 'video',
                'extension' => 'mp4',
                'mime_type' => 'video/mp4',
                'size' => 10485760,
            ]);
        }

        $this->command->info('Files module seeded successfully.');
    }
}
