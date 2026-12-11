<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('letters', function (Blueprint $table): void {
            $table->id();
            $table->string('reference_code', 32)->unique();
            $table->string('recipient_mode', 24);
            $table->string('encryption_mode', 24);
            $table->longText('encrypted_payload');
            $table->string('crypto_salt', 64)->nullable();
            $table->string('crypto_iv', 64)->nullable();
            $table->string('secret_phrase_hint', 160)->nullable();
            $table->string('paper_theme', 32);
            $table->boolean('is_surprise_date')->default(false);
            $table->string('surprise_range_label', 120)->nullable();
            $table->string('delivery_hour', 5);
            $table->string('timezone', 80);
            $table->timestamp('deliver_at_utc')->nullable()->index();
            $table->string('sender_name', 120)->nullable();
            $table->string('recipient_name', 120)->nullable();
            $table->text('sender_email_encrypted');
            $table->char('sender_email_hash', 64)->index();
            $table->text('pending_sender_email_encrypted')->nullable();
            $table->char('pending_sender_email_hash', 64)->nullable()->index();
            $table->text('recipient_email_encrypted');
            $table->char('recipient_email_hash', 64)->index();
            $table->string('status', 32)->index();
            $table->string('sender_delivery_status', 32);
            $table->string('recipient_delivery_status', 32);
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('dispatched_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'deliver_at_utc', 'dispatched_at'], 'letters_dispatch_idx');
            $table->index(['status', 'created_at'], 'letters_cleanup_idx');
            $table->index(['sender_email_hash', 'created_at'], 'letters_quota_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letters');
    }
};
