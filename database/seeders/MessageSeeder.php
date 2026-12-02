<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Message;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        Message::create([
            'sender_name' => 'Student One',
            'sender_email' => 'student1@ucc.edu.jm',
            'subject' => 'Course Registration',
            'body' => 'I am having trouble registering for ITT307.',
        ]);

        Message::create([
            'sender_name' => 'Student Two',
            'sender_email' => 'student2@ucc.edu.jm',
            'subject' => 'Lab Access',
            'body' => 'When does the computer lab open?',
        ]);
    }
}