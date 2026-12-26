<?php

namespace App\Http\Controllers;

use App\Models\WhatsAppNumber;
use Illuminate\Http\Request;

class NumberController extends Controller
{
    public function index(Request $request)
    {
        $numbers = $request->user()->currentWorkspace()->numbers()->get();

        return view('numbers.index', compact('numbers'));
    }

    /**
     * Disconnects a number. Customers lose access to it here, but the WhatsApp Business app is unaffected.
     */
    public function disconnect(Request $request, WhatsAppNumber $number)
    {
        abort_unless($number->workspace_id === $request->user()->currentWorkspace()->id, 403);

        $number->update(['status' => 'pending', 'access_token' => null]);

        // TODO: call Meta to remove the subscription for this number.
        return back()->with('status', 'Number disconnected.');
    }
}
