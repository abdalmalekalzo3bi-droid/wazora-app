<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TemplateController extends Controller
{
    public function index(Request $request)
    {
        $templates = $request->user()->currentWorkspace()->templates()->latest()->get();

        return view('templates.index', compact('templates'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:512', 'regex:/^[a-z0-9_]+$/'],
            'language' => ['required', 'string', 'max:10'],
            'category' => ['required', 'in:utility,marketing,authentication'],
            'components' => ['required', 'array'],
        ]);

        $request->user()->currentWorkspace()->templates()->create($data + ['meta_status' => 'pending']);

        // TODO: submit to Meta (Message Templates API) and store the returned status.
        return redirect()->route('templates')->with('status', 'Template saved and queued for review.');
    }
}
