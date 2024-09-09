<?php

namespace App\Models;

use App\Models\Base\MessageChannelBase;
use stdClass;

class MessageChannel extends MessageChannelBase
{

    public function getChannelList($user_id)
    {
        $data = [];
        $model = self::with(['fromUser', 'toUser'])->where('from_id', $user_id)->orWhere('to_id', $user_id)->get();
        foreach ($model as $row) {
            if ($row->toUser->user_type == USER_TYPE_SEEKER) {
                $profile = Profile::where('user_id', $row->toUser->id)->first();
                $to_photo = $profile?->avatar ?? "";
            } else if ($row->toUser->user_type == USER_TYPE_EMPLOYER) {
                $company = Company::where('user_id', $row->toUser->id)->first();
                $to_photo = $company?->logo ?? "";
            }

            //from photo
            if ($row->fromUser->user_type == USER_TYPE_SEEKER) {
                $profile = Profile::where('user_id', $row->fromUser->id)->first();
                $from_photo = $profile?->avatar ?? "";
            } else if ($row->fromUser->user_type == USER_TYPE_EMPLOYER) {
                $company = Company::where('user_id', $row->fromUser->id)->first();
                $from_photo = $company?->logo ?? "";
            }

            $temp = new stdClass();
            $temp->id = $row->id;
            $temp->photo = $to_photo ?? '';
            $temp->from_photo = $from_photo ?? '';
            $temp->from_name = $row->fromUser ? $row->fromUser->name : null;
            $temp->to_name = $row->toUser ? $row->toUser->name : null;
            $data[] = $temp;
        }
        return $data;
    }

    public function channelExist($from_id, $to_id)
    {
        $model1 = self::where('from_id', $from_id)->orWhere('to_id', $to_id)->first();
        if (!empty($model1)) {
            return $model1;
        }
        $model2 = self::where('from_id', $to_id)->orWhere('to_id', $from_id)->first();
        if (!empty($model2)) {
            return $model2;
        }
    }
}
