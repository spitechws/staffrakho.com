<?php

namespace App\Services;

use App\Models\Message;

class MessageHelper
{

    public static function getNotifications()
    {
        $allMessage = Message::where('group', 'job_seeker')->get();
        $newMessageCount = Message::where(['group' => 'job_seeker', 'read_status' => 0])->count();
        return [
            'messages' => $allMessage,
            'new_message_count' => $newMessageCount
        ];
    }
}
