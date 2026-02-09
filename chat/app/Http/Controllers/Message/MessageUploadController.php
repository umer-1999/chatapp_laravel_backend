<?php

namespace App\Http\Controllers\Message;

use App\Http\Controllers\Controller;
use App\Http\Requests\Message\UploadMessageFileRequest;
use App\Http\Responses\Message\MessageSuccessResponse;
use App\Http\Responses\Message\MessageErrorResponse;
use App\Models\Message;
use App\Models\Channel;
use App\Services\GridFsService;

class MessageUploadController extends Controller
{
    protected $gridFsService;

    public function __construct(GridFsService $gridFsService)
    {
        $this->gridFsService = $gridFsService;
    }

    public function upload(UploadMessageFileRequest $request)
    {
        $channel = Channel::find($request->channel_id);

        if (!$channel) {
            return MessageErrorResponse::send('Channel not found', null, 404);
        }

        try {
            $fileData = $this->gridFsService->uploadFile($request->file('file'));

            $message = Message::create([
                'channel_id' => $request->channel_id,
                'user_id' => $request->user()->_id,
                'body' => $request->body,
                'file' => $fileData,
            ]);

            return MessageSuccessResponse::send(['message' => $message], 'File uploaded successfully', 201);
        } catch (\Exception $e) {
            return MessageErrorResponse::send('File upload failed: ' . $e->getMessage(), null, 500);
        }
    }
}
