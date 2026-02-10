<?php

namespace App\Services;

use MongoDB\Client;
use MongoDB\GridFS\Bucket;
use Illuminate\Http\UploadedFile;

class GridFsService
{
    protected $bucket;

    public function __construct()
    {
        $host = env('DB_HOST', '127.0.0.1');
        $port = env('DB_PORT', 27017);
        $connectionString = "mongodb://{$host}:{$port}";
        
        $client = new Client($connectionString);
        $database = $client->selectDatabase(env('DB_DATABASE', 'chat_app'));
        $this->bucket = $database->selectGridFSBucket();
    }

    public function uploadFile(UploadedFile $file): array
    {
        $stream = fopen($file->getRealPath(), 'r');
        
        $fileId = $this->bucket->uploadFromStream(
            $file->getClientOriginalName(),
            $stream,
            [
                'metadata' => [
                    'contentType' => $file->getMimeType(),
                    'size' => $file->getSize(),
                ]
            ]
        );

        fclose($stream);

        return [
            'file_id' => (string) $fileId,
            'filename' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
        ];
    }

    public function getFile($fileId)
    {
        return $this->bucket->openDownloadStream(new \MongoDB\BSON\ObjectId($fileId));
    }

    public function deleteFile($fileId): void
    {
        $this->bucket->delete(new \MongoDB\BSON\ObjectId($fileId));
    }
}
