<?php

    namespace App\Models;    
    use App\Models\Base\MessageBase;
use stdClass;

    class Message extends MessageBase
    {
        public function getMessageList($channel_id){
            $data = [];   
            $model = self::with(['fromUser','toUser'])->where('channel_id',$channel_id)->get();    
            foreach($model as $row){
                $temp = new stdClass();
                $temp->id = $row->id;
                $temp->channel_id = $row->channel_id;
                $temp->message = $row->message;
                $temp->attachment = $row->attachment;
                $temp->read_status = $row->read_status;
                $temp->created_at = $row->created_at;
                $temp->from_name = $row->fromUser ? $row->fromUser->name : null;
                $temp->to_name = $row->toUser ? $row->toUser->name : null;
                $data[]=$temp;
            }
            return $data;
        }
    }
    