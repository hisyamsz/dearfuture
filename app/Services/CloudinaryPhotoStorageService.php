<?php

namespace App\Services;

use App\Enums\PhotoResourceType;
use App\Enums\PhotoStorageDriver;
use App\Models\LetterPhoto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class CloudinaryPhotoStorageService
{
    public const DRIVER_CLOUDINARY = PhotoStorageDriver::Cloudinary->value;

    public const DRIVER_LOCAL = PhotoStorageDriver::Local->value;

    private const LOCAL_DIRECTORY = 'letter-photos';

    /**
     * @return list<UploadedFile>
     */
    public static function normalizeUploadedFiles(mixed $files): array
    {
        if ($files instanceof UploadedFile) {
            return [$files];
        }

        if (! is_array($files)) {
            return [];
        }

        return array_values(array_filter(
            $files,
            static fn (mixed $file): bool => $file instanceof UploadedFile
        ));
    }

    public function isCloudinaryConfigured(): bool
    {
        return $this->cloudName() !== ''
            && $this->apiKey() !== ''
            && $this->apiSecret() !== '';
    }

    /**
     * Upload a validated standard photo as a private authenticated Cloudinary image,
     * falling back to Laravel's private local disk when Cloudinary keys are absent.
     *
     * @return array<string, mixed>
     */
    public function uploadStandardPhoto(UploadedFile $file): array
    {
        $mimeType = $this->resolveImageMimeType($file);
        $extension = $this->extensionForMime($mimeType);
        $opaqueKey = 'df_'.bin2hex(random_bytes(16));

        return $this->storePhotoAsset(
            bytes: $this->readUploadedBytes($file),
            opaqueKey: $opaqueKey,
            filename: $opaqueKey.'.'.$extension,
            resourceType: PhotoResourceType::Image,
            mimeType: $mimeType,
            defaultFormat: $extension,
        );
    }

    /**
     * Upload a browser-encrypted photo blob as a private authenticated Cloudinary raw asset
     * so neither DearFuture nor Cloudinary can view the plaintext image.
     *
     * @return array<string, mixed>
     */
    public function uploadEncryptedBlob(UploadedFile $file): array
    {
        $opaqueKey = 'df_locked_'.bin2hex(random_bytes(16)).'.bin';

        return $this->storePhotoAsset(
            bytes: $this->readUploadedBytes($file),
            opaqueKey: $opaqueKey,
            filename: $opaqueKey,
            resourceType: PhotoResourceType::Raw,
            mimeType: 'application/octet-stream',
            defaultFormat: null,
        );
    }

    /**
     * Fetch raw photo bytes for an unlocked letter via a short-lived server-signed
     * Cloudinary private download URL (or private local disk).
     *
     * @return array{bytes: string, mime_type: string}
     */
    public function downloadPhotoBytes(LetterPhoto $photo): array
    {
        if ($photo->storage_driver === PhotoStorageDriver::Local) {
            return $this->readLocalPhoto($photo->storage_public_id, $photo->mime_type);
        }

        $downloadUrl = $this->buildPrivateDownloadUrl(
            publicId: $photo->storage_public_id,
            resourceType: $photo->storage_resource_type->value,
            format: $photo->storage_format,
        );

        $response = Http::timeout(20)->get($downloadUrl);
        if (! $response->successful()) {
            throw new RuntimeException('Cloudinary photo download failed with status '.$response->status().'.');
        }

        return [
            'bytes' => $response->body(),
            'mime_type' => $photo->mime_type,
        ];
    }

    public function deleteAsset(string $driver, string $publicId, string $resourceType): void
    {
        if ($driver === self::DRIVER_LOCAL) {
            Storage::disk('local')->delete($publicId);

            return;
        }

        if (! $this->isCloudinaryConfigured()) {
            throw new RuntimeException('Cloudinary credentials are required to delete remote photo assets.');
        }

        $signedParams = [
            'invalidate' => 'true',
            'public_id' => $publicId,
            'timestamp' => (string) time(),
            'type' => 'authenticated',
        ];

        $response = Http::asForm()->timeout(15)->post(
            $this->endpointFor($resourceType, 'destroy'),
            $this->withAuthFields($signedParams),
        );

        if (! $response->successful()) {
            throw new RuntimeException('Cloudinary asset deletion failed with status '.$response->status().'.');
        }

        $result = (string) $response->json('result', '');
        if (! in_array($result, ['ok', 'not found'], true)) {
            throw new RuntimeException('Unexpected Cloudinary destroy result: '.$result);
        }
    }

    /**
     * Build a short-lived signed Cloudinary private download URL.
     */
    public function buildPrivateDownloadUrl(
        string $publicId,
        string $resourceType,
        ?string $format = null,
        ?int $nowTimestamp = null,
    ): string {
        if (! $this->isCloudinaryConfigured()) {
            throw new RuntimeException('Cloudinary credentials are not configured.');
        }

        $now = $nowTimestamp ?? time();
        $signedParams = [
            'expires_at' => (string) ($now + 300),
            'public_id' => $publicId,
            'timestamp' => (string) $now,
            'type' => 'authenticated',
        ];

        if (is_string($format) && trim($format) !== '') {
            $signedParams['format'] = trim($format);
        }

        $query = http_build_query($this->withAuthFields($signedParams));

        return $this->endpointFor($resourceType, 'download').'?'.$query;
    }

    /**
     * Compute Cloudinary's alphabetical SHA-1 parameter signature.
     *
     * @param  array<string, string>  $params
     */
    public function signParameters(array $params, string $apiSecret): string
    {
        $filtered = array_filter($params, static fn (string $value): bool => $value !== '');
        ksort($filtered);

        $pairs = [];
        foreach ($filtered as $key => $value) {
            $pairs[] = $key.'='.$value;
        }

        return sha1(implode('&', $pairs).$apiSecret);
    }

    /**
     * @return array<string, mixed>
     */
    private function storePhotoAsset(
        string $bytes,
        string $opaqueKey,
        string $filename,
        PhotoResourceType $resourceType,
        string $mimeType,
        ?string $defaultFormat,
    ): array {
        if (! $this->isCloudinaryConfigured()) {
            $localPath = self::LOCAL_DIRECTORY.'/'.$filename;
            Storage::disk('local')->put($localPath, $bytes);

            return [
                'storage_driver' => PhotoStorageDriver::Local,
                'storage_public_id' => $localPath,
                'storage_resource_type' => $resourceType,
                'storage_format' => $defaultFormat,
                'mime_type' => $mimeType,
                'size_bytes' => strlen($bytes),
            ];
        }

        $uploaded = $this->uploadToCloudinary($bytes, $filename, $opaqueKey, $resourceType->value);

        return [
            'storage_driver' => PhotoStorageDriver::Cloudinary,
            'storage_public_id' => $uploaded['public_id'],
            'storage_resource_type' => $resourceType,
            'storage_format' => $resourceType === PhotoResourceType::Raw
                ? null
                : ($uploaded['format'] ?: $defaultFormat),
            'mime_type' => $mimeType,
            'size_bytes' => strlen($bytes),
        ];
    }

    /**
     * @return array{public_id: string, format: string}
     */
    private function uploadToCloudinary(
        string $bytes,
        string $filename,
        string $publicId,
        string $resourceType,
    ): array {
        $signedParams = [
            'public_id' => $publicId,
            'timestamp' => (string) time(),
            'type' => 'authenticated',
        ];

        if ($this->folder() !== '') {
            $signedParams['folder'] = $this->folder();
        }

        $response = Http::timeout(25)
            ->attach('file', $bytes, $filename)
            ->post($this->endpointFor($resourceType, 'upload'), $this->withAuthFields($signedParams));

        if (! $response->successful()) {
            throw new RuntimeException('Cloudinary photo upload failed with status '.$response->status().'.');
        }

        $returnedPublicId = (string) $response->json('public_id', '');
        if ($returnedPublicId === '') {
            throw new RuntimeException('Cloudinary upload response did not include a public_id.');
        }

        return [
            'public_id' => $returnedPublicId,
            'format' => (string) $response->json('format', ''),
        ];
    }

    /**
     * @return array{bytes: string, mime_type: string}
     */
    private function readLocalPhoto(string $publicId, string $mimeType): array
    {
        if (! Storage::disk('local')->exists($publicId)) {
            throw new RuntimeException('Stored photo asset could not be found.');
        }

        $bytes = Storage::disk('local')->get($publicId);
        if (! is_string($bytes)) {
            throw new RuntimeException('Stored photo asset could not be read.');
        }

        return [
            'bytes' => $bytes,
            'mime_type' => $mimeType,
        ];
    }

    /**
     * @param  array<string, string>  $signedParams
     * @return array<string, string>
     */
    private function withAuthFields(array $signedParams): array
    {
        return [
            ...$signedParams,
            'api_key' => $this->apiKey(),
            'signature' => $this->signParameters($signedParams, $this->apiSecret()),
        ];
    }

    private function endpointFor(string $resourceType, string $action): string
    {
        return sprintf(
            'https://api.cloudinary.com/v1_1/%s/%s/%s',
            rawurlencode($this->cloudName()),
            rawurlencode($resourceType),
            $action,
        );
    }

    private function readUploadedBytes(UploadedFile $file): string
    {
        $bytes = file_get_contents($file->getRealPath());
        if (! is_string($bytes) || $bytes === '') {
            throw new RuntimeException('Uploaded photo file could not be read.');
        }

        return $bytes;
    }

    private function resolveImageMimeType(UploadedFile $file): string
    {
        $mime = strtolower((string) $file->getMimeType());
        $allowed = config('dearfuture.photos.allowed_mimes', ['image/jpeg', 'image/png', 'image/webp']);

        if (! in_array($mime, $allowed, true)) {
            throw new RuntimeException('Unsupported image format.');
        }

        return $mime;
    }

    private function extensionForMime(string $mimeType): string
    {
        return match ($mimeType) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'jpg',
        };
    }

    private function cloudName(): string
    {
        return trim((string) config('dearfuture.photos.cloudinary.cloud_name', ''));
    }

    private function apiKey(): string
    {
        return trim((string) config('dearfuture.photos.cloudinary.api_key', ''));
    }

    private function apiSecret(): string
    {
        return trim((string) config('dearfuture.photos.cloudinary.api_secret', ''));
    }

    private function folder(): string
    {
        return trim((string) config('dearfuture.photos.cloudinary.folder', 'dearfuture/letters'), '/');
    }
}
