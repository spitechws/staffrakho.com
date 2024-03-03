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
}
