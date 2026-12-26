<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use Illuminate\Http\Request;

class InboxController extends Controller
{
    public function index(Request $request)
    {
        $workspace = $request->user()->currentWorkspace();

        $conversations = Conversation::query()
            ->where('workspace_id', $workspace->id)
            ->with('contact')
            ->orderByDesc('last_message_at')
            ->paginate(30);

        return view('inbox.index', compact('conversations'));
    }

    public function show(Request $request, Conversation $conversation)
    {
        $this->authorizeWorkspace($request, $conversation);

        return view('inbox.show', [
            'conversation' => $conversation->load('contact', 'messages'),
            'inWindow' => $conversation->isInServiceWindow(),
        ]);
    }

    public function send(Request $request, Conversation $conversation)
    {
        $this->authorizeWorkspace($request, $conversation);

        $data = $request->validate(['body' => ['required', 'string', 'max:4096']]);

        // Outside the 24h window, free-form text is refused; the agent must use a template.
        if (! $conversation->isInServiceWindow()) {
            return back()->withErrors(['body' => 'The 24-hour window is closed. Send an approved template instead.']);
        }

        // TODO: queue a job that calls the Cloud API and stores the message with status "queued".
        $conversation->messages()->create([
            'direction' => 'outbound',
            'type' => 'text',
            'body' => $data['body'],
            'status' => 'queued',
        ]);

        return back();
    }

    private function authorizeWorkspace(Request $request, Conversation $conversation): void
    {
        abort_unless($conversation->workspace_id === $request->user()->currentWorkspace()->id, 403);
    }
}
