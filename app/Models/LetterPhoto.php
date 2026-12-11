<?php

namespace App\Models;

use App\Enums\PhotoResourceType;
use App\Enums\PhotoStorageDriver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LetterPhoto extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'letter_id',
        'public_token',
        'sort_order',
        'storage_driver',
        'storage_public_id',
        'storage_resource_type',
        'storage_format',
        'mime_type',
        'size_bytes',
        'is_client_encrypted',
        'crypto_iv',
        'caption_encrypted',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'size_bytes' => 'integer',
            'is_client_encrypted' => 'boolean',
            'storage_driver' => PhotoStorageDriver::class,
            'storage_resource_type' => PhotoResourceType::class,
        ];
    }

    public function letter(): BelongsTo
    {
        return $this->belongsTo(Letter::class);
    }

    /**
     * Lightweight descriptor safe to pass to queued cleanup jobs after the DB row is deleted.
     *
     * @return array{driver: string, public_id: string, resource_type: string}
     */
    public function toStorageDescriptor(): array
    {
        return [
            'driver' => $this->storage_driver->value,
            'public_id' => $this->storage_public_id,
            'resource_type' => $this->storage_resource_type->value,
        ];
    }
}
