<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class WhatsAppWebhookController extends Controller
{
    /**
     * Meta webhook endpoint.
     * GET: verification handshake (hub.challenge).
     * POST: inbound messages and status updates. Verified by X-Hub-Signature-256.
     */
    public function handle(Request $request): Response
    {
        if ($request->isMethod('get')) {
            $ok = $request->query('hub_mode') === 'subscribe'
                && hash_equals((string) config('services.whatsapp.verify_token'), (string) $request->query('hub_verify_token'));

            return $ok
                ? response((string) $request->query('hub_challenge'), 200)
                : response('Forbidden', 403);
        }

        if (! $this->signatureIsValid($request)) {
            return response('Invalid signature', 401);
        }

        // Queue processing so Meta gets a fast 200 and events can be retried safely.
        // \App\Jobs\ProcessWhatsAppWebhook::dispatch($request->all());
        Log::info('whatsapp.webhook.received', ['entries' => count($request->input('entry', []))]);

        return response('EVENT_RECEIVED', 200);
    }

    private function signatureIsValid(Request $request): bool
    {
        $secret = (string) config('services.whatsapp.app_secret');
        $header = (string) $request->header('X-Hub-Signature-256');

        if ($secret === '' || ! str_starts_with($header, 'sha256=')) {
            return false;
        }

        $expected = 'sha256=' . hash_hmac('sha256', $request->getContent(), $secret);

        return hash_equals($expected, $header);
    }
}
