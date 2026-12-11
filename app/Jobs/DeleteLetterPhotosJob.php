<?php

namespace App\Jobs;

use App\Services\CloudinaryPhotoStorageService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DeleteLetterPhotosJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @var list<int>
     */
    public array $backoff = [15, 60, 300];

    /**
     * @param  list<array{driver: string, public_id: string, resource_type: string}>  $assets
     */
    public function __construct(
        public readonly array $assets,
    ) {}

    public function handle(CloudinaryPhotoStorageService $storage): void
    {
        foreach ($this->assets as $asset) {
            $storage->deleteAsset(
                driver: $asset['driver'],
                publicId: $asset['public_id'],
                resourceType: $asset['resource_type'],
            );
        }
    }
}
