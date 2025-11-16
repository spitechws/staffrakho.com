<?php

namespace App\Models;

use App\Models\Base\MessageBase;
use stdClass;

class Message extends MessageBase
{
    public function getMessageList($channel_id)
    {
        $data = [];

        $messages = self::with(['fromUser', 'toUser'])
            ->where('channel_id', $channel_id)
            ->orderBy('created_at') // Optional: order messages chronologically
            ->get();

        foreach ($messages as $message) {
            $toUser = $message->toUser;
            $fromUser = $message->fromUser;

            if (!$toUser) {
                continue;
            }

            $photo = $this->resolveUserPhoto($toUser);

            $temp = new stdClass();
            $temp->id = $message->id;
            $temp->channel_id = $message->channel_id;
            $temp->from_id = $message->from_id;
            $temp->to_id = $message->to_id;
            $temp->message = $message->message;
            $temp->attachment = $message->attachment;
            $temp->read_status = $message->read_status;
            $temp->created_at = $message->created_at;
            $temp->photo = $photo;
            $temp->from_name = $fromUser?->name ?? null;
            $temp->to_name = $toUser?->name ?? null;

            $data[] = $temp;
        }

        return $data;
    }

    /**
     * Resolve user photo (avatar/logo) based on user type
     */
    private function resolveUserPhoto($user): string
    {
        if ($user->user_type == USER_TYPE_SEEKER) {
            return Profile::where('user_id', $user->id)->value('avatar') ?? '';
        } elseif ($user->user_type == USER_TYPE_EMPLOYER) {
            return Company::where('user_id', $user->id)->value('logo') ?? '';
        }
        return '';
    }
}
