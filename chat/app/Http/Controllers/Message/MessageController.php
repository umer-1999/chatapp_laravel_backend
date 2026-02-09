<?php

namespace App\Http\Controllers\Message;

use App\Http\Controllers\Controller;
use App\Http\Requests\Message\StoreMessageRequest;
use App\Http\Requests\Message\UpdateMessageRequest;
use App\Http\Responses\Message\MessageSuccessResponse;
use App\Http\Responses\Message\MessageErrorResponse;
use App\Models\Message;
use App\Models\Channel;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $channelId = $request->query('channel_id');

        if (!$channelId) {
            return MessageErrorResponse::send('channel_id is required', null, 400);
        }

        $channel = Channel::find($channelId);

        if (!$channel) {
            return MessageErrorResponse::send('Channel not found', null, 404);
        }

        $messages = Message::where('channel_id', $channelId)
            ->orderBy('created_at', 'asc')
            ->get();

        return MessageSuccessResponse::send(['messages' => $messages], 'Messages retrieved successfully');
    }

    public function store(StoreMessageRequest $request)
    {
        $channel = Channel::find($request->channel_id);

        if (!$channel) {
            return MessageErrorResponse::send('Channel not found', null, 404);
        }

        $message = Message::create([
            'channel_id' => $request->channel_id,
            'user_id' => $request->user()->_id,
            'body' => $request->body,
        ]);

        return MessageSuccessResponse::send(['message' => $message], 'Message created successfully', 201);
    }

    public function update(UpdateMessageRequest $request, $id)
    {
        $message = Message::where('_id', $id)
            ->where('user_id', $request->user()->_id)
            ->first();

        if (!$message) {
            return MessageErrorResponse::send('Message not found or unauthorized', null, 404);
        }

        $message->update(['body' => $request->body]);

        return MessageSuccessResponse::send(['message' => $message], 'Message updated successfully');
    }

    public function destroy(Request $request, $id)
    {
        $message = Message::where('_id', $id)
            ->where('user_id', $request->user()->_id)
            ->first();

        if (!$message) {
            return MessageErrorResponse::send('Message not found or unauthorized', null, 404);
        }

        $message->delete();

        return MessageSuccessResponse::send([], 'Message deleted successfully');
    }
}
