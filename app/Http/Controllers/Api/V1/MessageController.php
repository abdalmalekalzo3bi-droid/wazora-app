<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'to' => ['required', 'string', 'regex:/^[0-9]{8,15}$/'],
            'type' => ['required', 'in:text,template'],
            'text' => ['required_if:type,text', 'string', 'max:4096'],
            'template' => ['required_if:type,template', 'string'],
        ]);

        // TODO: resolve the contact and conversation, enforce the 24h window for text,
        //       then queue the Cloud API call. Return 202 with the queued message.
        return response()->json(['status' => 'queued'], 202);
    }

    public function show(Request $request, Message $message): JsonResponse
    {
        $workspace = $request->attributes->get('workspace');

        abort_unless($message->conversation->workspace_id === $workspace->id, 404);

        return response()->json($message);
    }
}
