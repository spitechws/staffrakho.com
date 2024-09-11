<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Message;
use App\Models\MessageChannel;
use App\Models\User;
use Google\ApiCore\ApiException;
use GPBMetadata\Google\Protobuf\Api;
use Illuminate\Broadcasting\Channel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class MessageController extends ApiController
{

    public function channel(Request $request, MessageChannel $messageChannel)
    {
        $model = $messageChannel->getChannelList($request->user()->id);
        return $this->sendSuccess('channel list', $model);
    }

    public function message(Request $request, Message $message, $channel_id)
    {
        $model = $message->getMessageList($channel_id);
        return $this->sendSuccess('message list', $model);
    }

    public function messageAdd(Request $request, $channel_id)
    {
        try {

            $request->validate([
                'message' => 'required'
            ]);

            $from_id = $request->user()->id;

            // Retrieve records using Eloquent
            $channel = MessageChannel::where('id', $channel_id)
                ->where(function ($query) use ($from_id) {
                    $query->where('from_id', $from_id)
                        ->orWhere('to_id', $from_id);
                })
                ->first();

            // Check if no results found
            if (empty($channel->id)) {
                return $this->sendError("Channel is invalid or you not belongs to this channel");
            }

            $model = new Message();
            $model->from_id = $from_id;
            $model->to_id = $channel->to_id;
            $model->message = $request->message;
            $model->channel_id = $channel->id;
            if ($request->has('attachment')) {
                $file = $request->file('attachment');
                $model->attachment = uploadMedia($file, 'message');
            }
            if ($model->save()) {
                return $this->sendSuccess("Message sent successfully");
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function channelAdd(Request $request, MessageChannel $messageChannel)
    {
        try {

            $request->validate([
                'to_id' => VALIDATE_ID
            ]);

            $from_id = $request->user()->id;
            $to_id = $request->to_id;

            $toUser = User::where(['id' => $to_id])->whereIn('user_type', [USER_TYPE_SEEKER, USER_TYPE_EMPLOYER])->first();
            if (empty($toUser->id)) {
                throw new ApiException("To User Id not exist");
            }

            $model = $messageChannel->channelExist($from_id, $to_id);
            if (empty($model)) {
                $model = new MessageChannel();
                $model->from_id = $request->user()->id;
                $model->to_id = $request->to_id;
                $model->save();
            }
            return $this->sendSuccess("Channel details", $model);
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function channelDelete(Request $request, $channel_id)
    {
        try {
            $from_id = $request->user()->id;
            $channel = MessageChannel::where(['from_id' => $from_id, 'id' => $channel_id])->first();
            if (empty($channel->id)) {
                throw new ApiException('Channel not exist');
            }
            //delete all message of channel
            Message::where('channel_id', $channel->id)->delete();

            //Delete channel
            $channel->delete();
            return $this->sendSuccess("Chanel deleted successfully");
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }


    //Delete particular message
    public function messageDelete(Request $request, $message_id)
    {
        try {
            $from_id = $request->user()->id;
            $message = Message::where(['from_id' => $from_id, 'id' => $message_id])->first();
            if(empty($message->id)){
                throw new ApiException("Message not exist");
            }
            //Delete message
            $message->delete();
            return $this->sendSuccess("Message deleted successfully");
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    //Delete all messages of particular channel
    public function clearChat(Request $request, $channel_id)
    {
        try {
            $from_id = $request->user()->id;
            $channel = MessageChannel::where(['from_id' => $from_id, 'id' => $channel_id])->first();
            if (empty($channel->id)) {
                throw new ApiException('Channel not exist');
            }

            Message::where(['id' => $channel_id])->delete();
            return $this->sendSuccess("All messages deleted successfully");
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }
}
