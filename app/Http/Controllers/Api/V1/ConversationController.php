<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function index(Request $request)
    {
        $workspace = $request->attributes->get('workspace');

        return Conversation::query()
            ->where('workspace_id', $workspace->id)
            ->with('contact')
            ->orderByDesc('last_message_at')
            ->cursorPaginate(30);
    }

    public function show(Request $request, Conversation $conversation)
    {
        abort_unless($conversation->workspace_id === $request->attributes->get('workspace')->id, 404);

        return $conversation->load('contact', 'messages');
    }
}
