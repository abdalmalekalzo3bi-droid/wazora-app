@extends('layouts.app')
@section('title', 'Templates')
@section('content')
<h1>Message templates</h1>
<p class="muted">Templates need Meta approval before you can send them outside the 24-hour window.</p>

<div class="card" style="padding:0">
    <table>
        <thead><tr><th>Name</th><th>Category</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($templates as $template)
            <tr>
                <td>{{ $template->name }}</td>
                <td>{{ $template->category }}</td>
                <td>{{ $template->meta_status }}@if ($template->rejection_reason) <span class="muted">({{ $template->rejection_reason }})</span>@endif</td>
            </tr>
        @empty
            <tr><td colspan="3" class="muted">No templates yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<form method="POST" action="{{ route('templates.store') }}" class="card">
    @csrf
    <label for="name">Name (lowercase, underscores)</label>
    <input id="name" name="name" required pattern="[a-z0-9_]+" maxlength="100">
    <label for="language">Language</label>
    <input id="language" name="language" value="en_US" required maxlength="10">
    <label for="category">Category</label>
    <select id="category" name="category" required>
        <option value="utility">Utility</option>
        <option value="marketing">Marketing</option>
        <option value="authentication">Authentication</option>
    </select>
    <label for="body">Body</label>
    <input type="hidden" name="components[0][type]" value="BODY">
    <textarea id="body" name="components[0][text]" rows="4" required></textarea>
    <div style="margin-top:12px"><button class="btn" type="submit">Save and submit for review</button></div>
</form>
@endsection
