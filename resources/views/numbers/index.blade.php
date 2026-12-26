@extends('layouts.app')
@section('title', 'Numbers')
@section('content')
<h1>WhatsApp numbers</h1>
<p class="muted">Connect a business number through Meta's official Embedded Signup. You can keep using the WhatsApp Business app on your phone.</p>

@forelse ($numbers as $number)
    <div class="card" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <div>
            <strong>{{ $number->display_phone_number }}</strong>
            <div class="muted">Status: {{ $number->status }}@if ($number->quality_rating) · Quality: {{ $number->quality_rating }}@endif</div>
        </div>
        <form method="POST" action="{{ route('numbers.disconnect', $number) }}" onsubmit="return confirm('Disconnect this number?')">
            @csrf
            @method('DELETE')
            <button class="btn secondary" type="submit">Disconnect</button>
        </form>
    </div>
@empty
    <div class="card muted">No numbers connected yet.</div>
@endforelse

<div class="card">
    <button id="connect" class="btn" type="button">Connect a number</button>
    <p class="muted" id="connect-status"></p>
</div>

{{-- Embedded Signup launch. Needs META_APP_ID and the Embedded Signup config_id in .env. --}}
<script>
(function () {
    const btn = document.getElementById('connect');
    const status = document.getElementById('connect-status');
    btn.addEventListener('click', async () => {
        try {
            const res = await fetch(@json(route('numbers.signup')), {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': @json(csrf_token()), 'Accept': 'application/json' },
            });
            const data = await res.json();
            if (!window.FB) { status.textContent = 'Meta SDK not loaded yet. Try again in a moment.'; return; }
            window.FB.login(() => {}, {
                config_id: data.config_id,
                response_type: 'code',
                override_default_response_type: true,
                extras: { setup: {}, sessionInfoVersion: '3' },
            });
        } catch (e) {
            status.textContent = 'Could not start the connection. Please try again.';
        }
    });
})();
</script>
@endsection
