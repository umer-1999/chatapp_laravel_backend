<?php

namespace App\Http\Requests\Message;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Http\Responses\Message\MessageErrorResponse;

class UploadMessageFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'channel_id' => 'required|string',
            'body' => 'nullable|string|max:5000',
            'file' => 'required|file|max:10240|mimes:jpg,jpeg,png,gif,pdf,doc,docx,txt,mp3,wav,mp4',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            MessageErrorResponse::send('Validation failed', $validator->errors(), 422)
        );
    }
}
