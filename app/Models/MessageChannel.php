<?php

namespace App\Models;

use App\Models\Base\MessageChannelBase;
use stdClass;

class MessageChannel extends MessageChannelBase
{

    public function getChannelList($user_id)
    {
        $data = [];

        $channels = self::with(['fromUser', 'toUser'])
            ->where('from_id', $user_id)
            ->orWhere('to_id', $user_id)
            ->get();

        foreach ($channels as $row) {
            // Determine the other party
            $isFrom = $row->from_id == $user_id;
            $otherUser = $isFrom ? $row->toUser : $row->fromUser;

            if (!$otherUser) {
                continue;
            }

            // Get photo and name based on user type
            $otherName = '';
            $otherPhoto = '';
            $otherRole = '';

            if ($otherUser->user_type == USER_TYPE_SEEKER) {
                $profile = Profile::where('user_id', $otherUser->id)->first();
                $otherPhoto = $profile?->avatar ?? '';
                $otherName = $otherUser->name ?? '';
                $otherRole = "seeker";
            } elseif ($otherUser->user_type == USER_TYPE_EMPLOYER) {
                $company = Company::where('user_id', $otherUser->id)->first();
                $otherPhoto = $company?->logo ?? '';
                $otherName = $company?->cname ?? '';
                $otherRole = "employer";
            }

            $temp = new stdClass();
            $temp->id = $row->id;
            $temp->role = $otherRole;
            $temp->name = $otherName;
            $temp->photo = $otherPhoto;
            $temp->chat_with = $isFrom ? $row->to_id : $row->from_id;
            $temp->last_message = $row->last_message ?? null; // optional

            $data[] = $temp;
        }

        return $data;
    }


    public function channelExist($from_id, $to_id)
    {
        return self::where(function ($query) use ($from_id, $to_id) {
            $query->where('from_id', $from_id)
                ->where('to_id', $to_id)
                ->orWhere(function ($query) use ($from_id, $to_id) {
                    $query->where('from_id', $to_id)
                        ->where('to_id', $from_id);
                });
        })->first();
    }
}
