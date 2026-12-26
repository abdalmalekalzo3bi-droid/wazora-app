# Wazora App (Phase 1 skeleton)

This is the Laravel application for Wazora. The marketing site is separate (WordPress on Hostinger).

## Status

- Skeleton: routes, core migrations, models, middleware, controllers with TODOs at each external call, and the Meta webhook handler.
- Not yet run. Composer could not reach Packagist from the build sandbox, so dependencies are not installed.

## Set up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Environment you must set

| Variable | Purpose |
|---|---|
| `WHATSAPP_APP_SECRET` | Verifies webhook signatures (Meta app secret) |
| `WHATSAPP_VERIFY_TOKEN` | Webhook verification handshake (any random string you choose) |
| `META_APP_ID` / `META_APP_SECRET` | Embedded Signup and Graph API calls |
| `STRIPE_KEY` / `STRIPE_SECRET` / `CASHIER_WEBHOOK_SECRET` | Subscriptions |
| `GOOGLE_CLIENT_ID` / `GOOGLE_CLIENT_SECRET` | Google login |
| `FACEBOOK_CLIENT_ID` / `FACEBOOK_CLIENT_SECRET` | Facebook login |

Never commit real values. Keep them in `.env` on the server, not in the repo.

## Structure

- `routes/web.php`: pages, auth, billing gate (`subscribed` middleware), inbox, numbers, templates, API keys, webhook.
- `routes/api.php`: developer API under `/api/v1`, authenticated by API key.
- `database/migrations/…create_core_tables.php`: workspaces, numbers, contacts, conversations, messages, templates, API keys.
- `app/Http/Controllers/WhatsAppWebhookController.php`: handshake and signature check.

## Still to build

1. Blade views referenced by the controllers (login, billing, inbox, numbers, templates, API keys, legal pages).
2. Stripe wiring in `BillingController::checkout` (Cashier, 3-day trial) and setting `subscribed_at` on webhook.
3. Meta calls: Embedded Signup token exchange, sending messages, template submission, webhook processing job.
4. Tests with Pest for the billing gate, webhook signature, and API key auth.

## Notes

- Webhook POST must stay idempotent: `messages.wa_message_id` is unique for this reason.
- Access tokens are stored in `whatsapp_numbers.access_token`. Add an `encrypted` cast on the model before any real token is saved.
