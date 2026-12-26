@extends('layouts.app')
@section('title', 'Billing')
@section('content')
<h1>Billing</h1>
@if ($workspace?->hasActiveSubscription())
    <div class="card">You are on the <strong>{{ ucfirst($workspace->plan) }}</strong> plan. Your inbox and number tools are unlocked.</div>
@else
    <p class="muted">Start a 3-day free trial. A card is required to start. Inbox, numbers, templates and API access unlock after you subscribe.</p>
@endif
<div class="grid">
    @foreach ($plans as $key => $plan)
        <div class="card">
            <h2 style="margin-top:0;text-transform:capitalize">{{ $key }}</h2>
            <p><strong>${{ $plan['price'] }}</strong> / month</p>
            <ul class="muted" style="padding-inline-start:18px">
                <li>{{ $plan['agents'] }} agents</li>
                <li>{{ $plan['numbers'] }} WhatsApp numbers</li>
            </ul>
            <form method="POST" action="{{ route('billing.checkout') }}">
                @csrf
                <input type="hidden" name="plan" value="{{ $key }}">
                <button class="btn" type="submit">Start 3-day trial</button>
            </form>
        </div>
    @endforeach
</div>
<p class="muted">Meta message fees are billed at Meta's rates and shown on your invoice.</p>
@endsection
