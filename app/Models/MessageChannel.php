<?php

    namespace App\Models;    
    use App\Models\Base\MessageChannelBase;    
    
    class MessageChannel extends MessageChannelBase
    {

        public function getChannelList($user_id){
            $model = self::where('from_id',$user_id)->orWhere('to_id',$user_id)->get();
            return $model;
        }

        public function channelExist($from_id,$to_id){
            $model1 = self::where('from_id',$from_id)->orWhere('to_id',$to_id)->first();
            if(!empty($model1)){
                return $model1;
            }
            $model2 = self::where('from_id',$to_id)->orWhere('to_id',$from_id)->first();
            if(!empty($model2)){
                return $model2;
            }
        }
    }
    