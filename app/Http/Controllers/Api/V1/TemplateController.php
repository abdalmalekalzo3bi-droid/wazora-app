<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $workspace = $request->attributes->get('workspace');

        return response()->json($workspace->templates()->get(['id', 'name', 'language', 'category', 'meta_status']));
    }

    public function store(Request $request): JsonResponse
    {
        $workspace = $request->attributes->get('workspace');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:512', 'regex:/^[a-z0-9_]+$/'],
            'language' => ['required', 'string', 'max:10'],
            'category' => ['required', 'in:utility,marketing,authentication'],
            'components' => ['required', 'array'],
        ]);

        $template = $workspace->templates()->create($data + ['meta_status' => 'pending']);

        return response()->json($template, 201);
    }
}
