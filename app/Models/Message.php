<?php

namespace App\Models;

use App\Models\Base\MessageBase;
use stdClass;

class Message extends MessageBase
{
    public function getUsersMessage($userId)
    {
        // Retrieve records with serialized data
        $records = self::all();
        $matchingRecords = [];
        foreach ($records as $record) {
            $serializedData = unserialize($record->to);
            if (is_array($serializedData) && in_array($userId, $serializedData)) {
                $temp = new stdClass();
                $temp->message = $record->message;
                $temp->date = configDatetime($record->updated_at);
                $matchingRecords[] = $temp;
            }
        }
        return $matchingRecords;
    }

    public function notifications()
    {
        $Where = ['job_seeker', 'both'];
        if (isEmployer()) {
            $Where = ['employer', 'both'];
        }
        $newMessageCount = self::whereIn('group', $Where)->where('read', 0)->count();
        $messages = self::whereIn('group', $Where)->orderBy('id', 'desc')
            ->take(10)
            ->get();
        $data = [
            'new_message_count' => $newMessageCount,
            'messages' => $messages
        ];
       // debug($data);
        return $data;
    }

    public function markMessageRead()
    {
        $group = 'job_seeker';
        if (isEmployer()) {
            $group = 'employer';
        }
        self::whereIn('group', [$group, 'both'])
            ->where('read', 0)
            ->update(['read' => 1]);
    }
}
