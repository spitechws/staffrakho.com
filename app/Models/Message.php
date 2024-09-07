<?php

    namespace App\Models;    
    use App\Models\Base\MessageBase;    
    
    class Message extends MessageBase
    {
        public function getMessageList($channel_id){
            $model = self::where('channel_id',$channel_id)->get();
            return $model;
        }
    }
    