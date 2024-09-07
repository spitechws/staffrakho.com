<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Message;
use App\Models\MessageChannel;
use App\Services\ApiService;
use Google\ApiCore\ApiException;
use Illuminate\Http\Request;
use Throwable;

class MessageController extends ApiController
{

    public function channel(Request $request, MessageChannel $messageChannel)
    {
        $model = $messageChannel->getChannelList($request->user()->id);
        return $this->sendSuccess('channel list', $model);
    }

    public function message(Request $request, ApiService $apiService)
    {
        $model = $apiService->jobSeekerProfile($request->user()->id);
        return $this->sendSuccess('channel list', $model);
    }

    public function messageAdd(Request $request)
    {
        try {

            $request->validate([
                'to_id' => 'required',
                'message' => 'required',
                'channel_id' => 'required',
            ]);

            $model = new Message();
            $model->from_id = $request->user()->id;
            $model->to_id = $request->to_id;
            $model->message = $request->message;
            $model->channel_id = $request->channel_id;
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
                'to_id' => 'required'
            ]);

            $from_id = $request->user()->id;
            $to_id = $request->to_id;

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
}
