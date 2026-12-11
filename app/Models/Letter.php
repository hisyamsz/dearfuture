<?php

namespace App\Models;

use App\Enums\DeliveryPartyStatus;
use App\Enums\EncryptionMode;
use App\Enums\LetterStatus;
use App\Enums\PaperTheme;
use App\Enums\RecipientMode;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Letter extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'reference_code',
        'recipient_mode',
        'encryption_mode',
        'encrypted_payload',
        'crypto_salt',
        'crypto_iv',
        'secret_phrase_hint',
        'paper_theme',
        'is_surprise_date',
        'surprise_range_label',
        'delivery_hour',
        'timezone',
        'deliver_at_utc',
        'sender_name',
        'recipient_name',
        'sender_email_encrypted',
        'sender_email_hash',
        'pending_sender_email_encrypted',
        'pending_sender_email_hash',
        'recipient_email_encrypted',
        'recipient_email_hash',
        'status',
        'sender_delivery_status',
        'recipient_delivery_status',
        'verified_at',
        'dispatched_at',
        'delivered_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'recipient_mode' => RecipientMode::class,
            'encryption_mode' => EncryptionMode::class,
            'paper_theme' => PaperTheme::class,
            'status' => LetterStatus::class,
            'sender_delivery_status' => DeliveryPartyStatus::class,
            'recipient_delivery_status' => DeliveryPartyStatus::class,
            'is_surprise_date' => 'boolean',
            'deliver_at_utc' => 'datetime',
            'verified_at' => 'datetime',
            'dispatched_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    /**
     * Content-blind scope for Admin Operations Console queries.
     * Excludes encrypted_payload, crypto_salt, crypto_iv, and secret_phrase_hint.
     */
    public function scopeAdminMetadata(Builder $query): Builder
    {
        return $query->select([
            'id',
            'reference_code',
            'recipient_mode',
            'encryption_mode',
            'paper_theme',
            'is_surprise_date',
            'surprise_range_label',
            'delivery_hour',
            'timezone',
            'deliver_at_utc',
            'sender_email_hash',
            'recipient_email_hash',
            'status',
            'sender_delivery_status',
            'recipient_delivery_status',
            'verified_at',
            'dispatched_at',
            'delivered_at',
            'created_at',
            'updated_at',
        ]);
    }

    /**
     * Public manage/safety scope: includes party labels and encrypted emails
     * while excluding encrypted_payload, crypto_salt, crypto_iv, and secret_phrase_hint.
     */
    public function scopeWithoutSecretContent(Builder $query): Builder
    {
        return $query->select([
            'id',
            'reference_code',
            'recipient_mode',
            'encryption_mode',
            'paper_theme',
            'is_surprise_date',
            'surprise_range_label',
            'delivery_hour',
            'timezone',
            'deliver_at_utc',
            'sender_name',
            'sender_email_encrypted',
            'sender_email_hash',
            'recipient_name',
            'recipient_email_encrypted',
            'recipient_email_hash',
            'pending_sender_email_encrypted',
            'pending_sender_email_hash',
            'status',
            'sender_delivery_status',
            'recipient_delivery_status',
            'verified_at',
            'dispatched_at',
            'delivered_at',
            'created_at',
            'updated_at',
        ]);
    }

    public function accessLinks(): HasMany
    {
        return $this->hasMany(LetterAccessLink::class);
    }

    public function abuseReports(): HasMany
    {
        return $this->hasMany(AbuseReport::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(LetterPhoto::class)->orderBy('sort_order');
    }

    public function isReadyToOpen(): bool
    {
        if ($this->deliver_at_utc === null) {
            return false;
        }

        return $this->deliver_at_utc->lessThanOrEqualTo(now('UTC'));
    }

    public function isDeliverable(): bool
    {
        return ! in_array($this->status, [
            LetterStatus::PendingVerification,
            LetterStatus::Canceled,
            LetterStatus::Expired,
        ], true);
    }

    public static function settlePartyDelivery(
        int $letterId,
        string $partyColumn,
        DeliveryPartyStatus $partyStatus,
    ): ?self {
        return DB::transaction(function () use ($letterId, $partyColumn, $partyStatus): ?self {
            $locked = self::query()->lockForUpdate()->find($letterId);

            if ($locked === null || ! $locked->isDeliverable()) {
                return null;
            }

            $locked->{$partyColumn} = $partyStatus;
            $locked->status = $locked->recomputeOverallStatus();

            if (
                in_array($locked->status, [LetterStatus::Delivered, LetterStatus::SuppressedOptOut], true)
                && $locked->delivered_at === null
            ) {
                $locked->delivered_at = now('UTC');
            }

            $locked->save();

            return $locked;
        });
    }

    /**
     * Recompute overall letter status from independent sender and recipient delivery states.
     */
    public function recomputeOverallStatus(): LetterStatus
    {
        if ($this->recipient_mode === RecipientMode::Myself) {
            return match ($this->sender_delivery_status) {
                DeliveryPartyStatus::Delivered => LetterStatus::Delivered,
                DeliveryPartyStatus::Failed => LetterStatus::Failed,
                default => $this->status,
            };
        }

        if (
            $this->sender_delivery_status === DeliveryPartyStatus::Failed
            || $this->recipient_delivery_status === DeliveryPartyStatus::Failed
        ) {
            return LetterStatus::Failed;
        }

        if (
            $this->sender_delivery_status === DeliveryPartyStatus::Delivered
            && $this->recipient_delivery_status === DeliveryPartyStatus::SuppressedOptOut
        ) {
            return LetterStatus::SuppressedOptOut;
        }

        if (
            $this->sender_delivery_status === DeliveryPartyStatus::Delivered
            && $this->recipient_delivery_status === DeliveryPartyStatus::Delivered
        ) {
            return LetterStatus::Delivered;
        }

        return LetterStatus::Scheduled;
    }
}
