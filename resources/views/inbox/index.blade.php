@extends('layouts.app')
@section('title', 'Inbox')
@section('content')
<h1>Inbox</h1>
@if ($conversations->isEmpty())
    <div class="card muted">No conversations yet. Connect a number to start receiving messages.</div>
@else
    <div class="card" style="padding:0">
        <table>
            <thead><tr><th>Contact</th><th>Last message</th><th>Unread</th></tr></thead>
            <tbody>
            @foreach ($conversations as $conversation)
                <tr>
                    <td><a href="{{ route('inbox.show', $conversation) }}">{{ $conversation->contact->name ?? $conversation->contact->wa_id }}</a></td>
                    <td class="muted">{{ $conversation->last_message_at?->diffForHumans() }}</td>
                    <td>{{ $conversation->unread_count ?: '' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    {{ $conversations->links() }}
@endif
@endsection
