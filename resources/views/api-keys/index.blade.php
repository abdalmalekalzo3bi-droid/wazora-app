@extends('layouts.app')
@section('title', 'API keys')
@section('content')
<h1>API keys</h1>

@if (session('new_api_key'))
    <div class="card">
        <strong>Copy your new key now. You will not see it again.</strong>
        <p><code style="word-break:break-all">{{ session('new_api_key') }}</code></p>
    </div>
@endif

<div class="card" style="padding:0">
    <table>
        <thead><tr><th>Name</th><th>Last used</th><th></th></tr></thead>
        <tbody>
        @forelse ($keys as $key)
            <tr>
                <td>{{ $key->name }}</td>
                <td class="muted">{{ $key->last_used_at?->diffForHumans() ?? 'Never' }}</td>
                <td>
                    <form method="POST" action="{{ route('api-keys.destroy', $key) }}">
                        @csrf @method('DELETE')
                        <button class="btn secondary" type="submit">Revoke</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3" class="muted">No keys yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<form method="POST" action="{{ route('api-keys.store') }}" class="card">
    @csrf
    <label for="name">Key name</label>
    <input id="name" name="name" required maxlength="100" placeholder="e.g. Production server">
    <div style="margin-top:12px"><button class="btn" type="submit">Create key</button></div>
</form>
@endsection
