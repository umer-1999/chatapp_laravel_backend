<?php

namespace App\Http\Controllers\Message;

use App\Http\Controllers\Controller;
use App\Http\Responses\Message\MessageErrorResponse;
use App\Models\Message;
use App\Services\GridFsService;
use Illuminate\Http\Request;

class MessageDownloadController extends Controller
{
    protected $gridFsService;

    public function __construct(GridFsService $gridFsService)
    {
        $this->gridFsService = $gridFsService;
    }

    public function download(Request $request, $messageId)
    {
        $message = Message::find($messageId);

        if (!$message || !$message->file) {
            return MessageErrorResponse::send('File not found', null, 404);
        }

        try {
            $stream = $this->gridFsService->getFile($message->file['file_id']);
            
            return response()->stream(function () use ($stream) {
                fpassthru($stream);
            }, 200, [
                'Content-Type' => $message->file['mime_type'],
                'Content-Disposition' => 'attachment; filename="' . $message->file['filename'] . '"',
                'Content-Length' => $message->file['size'],
            ]);
        } catch (\Exception $e) {
            return MessageErrorResponse::send('File download failed', null, 500);
        }
    }
}
