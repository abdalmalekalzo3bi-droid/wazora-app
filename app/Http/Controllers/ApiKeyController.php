<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\Request;

class ApiKeyController extends Controller
{
    public function index(Request $request)
    {
        $keys = $request->user()->currentWorkspace()->apiKeys()->latest()->get();

        return view('api-keys.index', compact('keys'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100']]);

        [, $raw] = ApiKey::issue($request->user()->currentWorkspace(), $data['name']);

        // Shown once. Only the hash is stored.
        return back()->with('new_api_key', $raw);
    }

    public function destroy(Request $request, ApiKey $key)
    {
        abort_unless($key->workspace_id === $request->user()->currentWorkspace()->id, 403);

        $key->update(['revoked_at' => now()]);

        return back()->with('status', 'API key revoked.');
    }
}
