<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Workspace = the customer's business account on Wazora
        Schema::create('workspaces', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('country', 2)->nullable();
            $table->string('support_email')->nullable();
            $table->string('plan')->nullable();          // starter | growth | business
            $table->unsignedTinyInteger('agent_limit')->default(2);
            $table->unsignedTinyInteger('number_limit')->default(1);
            $table->timestamp('subscribed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('workspace_user', function (Blueprint $table) {
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role')->default('agent');    // owner | agent
            $table->primary(['workspace_id', 'user_id']);
        });

        // Connected WhatsApp numbers (from Embedded Signup)
        Schema::create('whatsapp_numbers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->string('phone_number_id')->unique();     // Meta's ID, not the phone number
            $table->string('display_phone_number');
            $table->string('waba_id');                       // WhatsApp Business Account ID
            $table->text('access_token')->nullable();        // encrypted via model cast
            $table->string('status')->default('pending');    // pending | connected | verification_needed | restricted
            $table->string('quality_rating')->nullable();
            $table->unsignedInteger('messaging_limit')->nullable();
            $table->timestamps();
        });

        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->string('wa_id');                         // WhatsApp ID (phone)
            $table->string('name')->nullable();
            $table->timestamp('last_inbound_at')->nullable();// starts the 24h service window
            $table->timestamps();
            $table->unique(['workspace_id', 'wa_id']);
        });

        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('whatsapp_number_id')->constrained()->cascadeOnDelete();
            $table->foreignId('contact_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('unread_count')->default(0);
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->string('wa_message_id')->nullable()->unique(); // Meta's ID, used for idempotency
            $table->string('direction');                           // inbound | outbound
            $table->string('type')->default('text');               // text | image | document | audio | location | template
            $table->text('body')->nullable();
            $table->string('status')->default('queued');           // queued | sent | delivered | read | failed
            $table->string('failure_reason')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
        });

        Schema::create('message_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('language', 10)->default('en_US');
            $table->string('category');                            // utility | marketing | authentication
            $table->json('components');
            $table->string('meta_status')->default('pending');     // pending | approved | rejected
            $table->string('rejection_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('api_keys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('key_hash')->unique();                  // store only a hash, show the key once
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_keys');
        Schema::dropIfExists('message_templates');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
        Schema::dropIfExists('contacts');
        Schema::dropIfExists('whatsapp_numbers');
        Schema::dropIfExists('workspace_user');
        Schema::dropIfExists('workspaces');
    }
};
