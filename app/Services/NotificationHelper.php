<?php

namespace App\Services;

use App\Models\Message;
use App\Models\Notification;

class NotificationHelper
{

    public static function getNotifications()
    {
        // Retrieve notifications for 'JobSeeker' and 'Common' categories
        $notifications = Notification::whereIn('category', ['JobSeeker', 'Common'])->get();

        // Count unread messages for 'JobSeeker' category
        $unreadMessageCount = Notification::whereIn('category', ['JobSeeker', 'Common'])
            ->where('read_status', 0)
            ->count();

        return [
            'messages' => $notifications,
            'new_message_count' => $unreadMessageCount
        ];
    }
}
