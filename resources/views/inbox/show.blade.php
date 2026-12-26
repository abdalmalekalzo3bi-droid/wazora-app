@extends('layouts.app')
@section('title', 'Conversation')
@section('content')
<h1>{{ $conversation->contact->name ?? $conversation->contact->wa_id }}</h1>
<div class="card">
    @forelse ($conversation->messages->sortBy('created_at') as $message)
        <div class="msg {{ $message->direction === 'outbound' ? 'out' : 'in' }}">
            {{ $message->body ?? '['.$message->type.']' }}
            <div class="muted" style="font-size:12px">{{ $message->status }}</div>
        </div>
    @empty
        <p class="muted">No messages yet.</p>
    @endforelse
</div>

@if ($inWindow)
    <form method="POST" action="{{ route('inbox.send', $conversation) }}" class="card">
        @csrf
        <label for="body">Reply (within the 24-hour window)</label>
        <textarea id="body" name="body" rows="3" required maxlength="4096"></textarea>
        <div style="margin-top:10px"><button class="btn" type="submit">Send</button></div>
    </form>
@else
    <div class="card muted">The 24-hour customer service window has closed. Send an approved template to reopen the conversation.</div>
@endif
@endsection
