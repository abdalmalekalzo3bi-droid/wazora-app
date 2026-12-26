@extends('layouts.app')
@section('title', 'Log in')
@section('content')
<div class="card" style="max-width:420px;margin:40px auto;">
    <h1 style="margin-top:0">Log in to Wazora</h1>
    <p class="muted">Create an account or log in. Your first step is connecting a business number, after you start your trial.</p>

    <a class="btn secondary" style="display:block;text-align:center;margin:8px 0" href="{{ url('/auth/facebook/redirect') }}">Continue with Facebook</a>
    <a class="btn secondary" style="display:block;text-align:center;margin:8px 0" href="{{ url('/auth/google/redirect') }}">Continue with Google</a>
    <button class="btn secondary" style="display:block;width:100%;margin:8px 0" disabled title="Coming soon">Continue with WhatsApp (coming soon)</button>

    <p class="muted" style="margin-top:18px">By continuing, you agree to our <a href="https://wazora.app/terms.html">Terms</a> and <a href="https://wazora.app/privacy.html">Privacy Policy</a>.</p>
</div>
@endsection
