<?php

namespace App\Services;

use App\Models\Message;
use App\Models\Notification;

class NotificationHelper
{

    public static function getNotifications()
    {
        $allMessage = Notification::where('category', 'JobSeeker')->get();
        $newMessageCount = Message::where(['category' => 'JobSeeker', 'read_status' => 0])->count();
        return [
            'messages' => $allMessage,
            'new_message_count' => $newMessageCount
        ];
    }
}
