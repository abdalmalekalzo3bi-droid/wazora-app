<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WhatsAppEmbeddedSignupController extends Controller
{
    /**
     * Starts Meta Embedded Signup for the current workspace.
     * Creates a one-time state token, checked again in the callback to prevent CSRF.
     * The actual Meta dialog is loaded by the frontend with META_APP_ID.
     */
    public function start(Request $request)
    {
        $workspace = $request->user()->currentWorkspace();

        if ($workspace->numbers()->count() >= $workspace->number_limit) {
            return back()->withErrors(['numbers' => 'Your plan has reached its number limit.']);
        }

        $state = Str::random(40);
        $request->session()->put('embedded_signup_state', $state);

        return response()->json([
            'app_id' => config('services.meta.app_id'),
            'config_id' => config('services.meta.embedded_signup_config_id'),
            'state' => $state,
        ]);
    }
}
