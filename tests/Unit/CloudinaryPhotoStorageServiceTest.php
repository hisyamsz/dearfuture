<?php

namespace Tests\Unit;

use App\Enums\PhotoResourceType;
use App\Enums\PhotoStorageDriver;
use App\Models\LetterPhoto;
use App\Services\CloudinaryPhotoStorageService;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CloudinaryPhotoStorageServiceTest extends TestCase
{
    public function test_sign_parameters_sorts_alphabetically_and_computes_sha1(): void
    {
        $service = new CloudinaryPhotoStorageService;

        $signature = $service->signParameters([
            'timestamp' => '1700000000',
            'folder' => 'dearfuture/letters',
            'type' => 'authenticated',
            'public_id' => 'df_sample123',
            'empty_ignored' => '',
        ], 'top_secret_key');

        $expected = sha1('folder=dearfuture/letters&public_id=df_sample123&timestamp=1700000000&type=authenticatedtop_secret_key');

        $this->assertSame($expected, $signature);
    }

    public function test_build_private_download_url_signs_authenticated_image_and_raw_assets(): void
    {
        config()->set('dearfuture.photos.cloudinary', [
            'cloud_name' => 'demo-cloud',
            'api_key' => 'key-123',
            'api_secret' => 'secret-456',
            'folder' => 'dearfuture/letters',
        ]);

        $service = new CloudinaryPhotoStorageService;

        $imageUrl = $service->buildPrivateDownloadUrl(
            publicId: 'dearfuture/letters/df_abc',
            resourceType: 'image',
            format: 'png',
            nowTimestamp: 1700000000,
        );

        parse_str((string) parse_url($imageUrl, PHP_URL_QUERY), $imageQuery);
        $this->assertStringStartsWith('https://api.cloudinary.com/v1_1/demo-cloud/image/download?', $imageUrl);
        $this->assertSame('authenticated', $imageQuery['type']);
        $this->assertSame('png', $imageQuery['format']);
        $this->assertSame('1700000300', $imageQuery['expires_at']);
        $this->assertSame('key-123', $imageQuery['api_key']);
        $this->assertSame(
            $service->signParameters([
                'expires_at' => '1700000300',
                'format' => 'png',
                'public_id' => 'dearfuture/letters/df_abc',
                'timestamp' => '1700000000',
                'type' => 'authenticated',
            ], 'secret-456'),
            $imageQuery['signature']
        );

        $rawUrl = $service->buildPrivateDownloadUrl(
            publicId: 'dearfuture/letters/df_locked.bin',
            resourceType: 'raw',
            format: null,
            nowTimestamp: 1700000000,
        );

        parse_str((string) parse_url($rawUrl, PHP_URL_QUERY), $rawQuery);
        $this->assertStringStartsWith('https://api.cloudinary.com/v1_1/demo-cloud/raw/download?', $rawUrl);
        $this->assertArrayNotHasKey('format', $rawQuery);
    }

    public function test_cloudinary_upload_download_and_destroy_requests_use_authenticated_endpoints(): void
    {
        config()->set('dearfuture.photos.cloudinary', [
            'cloud_name' => 'demo-cloud',
            'api_key' => 'key-123',
            'api_secret' => 'secret-456',
            'folder' => 'dearfuture/letters',
        ]);

        Http::fake([
            'https://api.cloudinary.com/v1_1/demo-cloud/image/upload' => Http::response([
                'public_id' => 'dearfuture/letters/df_uploaded_img',
                'format' => 'png',
                'resource_type' => 'image',
            ], 200),
            'https://api.cloudinary.com/v1_1/demo-cloud/raw/upload' => Http::response([
                'public_id' => 'dearfuture/letters/df_locked_blob.bin',
                'resource_type' => 'raw',
            ], 200),
            'https://api.cloudinary.com/v1_1/demo-cloud/image/download*' => Http::response('PNG-RAW-BYTES', 200),
            'https://api.cloudinary.com/v1_1/demo-cloud/image/destroy' => Http::response(['result' => 'ok'], 200),
            'https://api.cloudinary.com/v1_1/demo-cloud/raw/destroy' => Http::response(['result' => 'not found'], 200),
        ]);

        $service = new CloudinaryPhotoStorageService;
        $standardFile = UploadedFile::fake()->image('memory.png', 120, 90);
        $uploadedImage = $service->uploadStandardPhoto($standardFile);

        $this->assertSame(PhotoStorageDriver::Cloudinary, $uploadedImage['storage_driver']);
        $this->assertSame('dearfuture/letters/df_uploaded_img', $uploadedImage['storage_public_id']);
        $this->assertSame(PhotoResourceType::Image, $uploadedImage['storage_resource_type']);
        $this->assertSame('png', $uploadedImage['storage_format']);

        $encryptedFile = UploadedFile::fake()->createWithContent('sealed-photo-1.bin', str_repeat('X', 64));
        $uploadedRaw = $service->uploadEncryptedBlob($encryptedFile);

        $this->assertSame(PhotoStorageDriver::Cloudinary, $uploadedRaw['storage_driver']);
        $this->assertSame(PhotoResourceType::Raw, $uploadedRaw['storage_resource_type']);
        $this->assertSame('application/octet-stream', $uploadedRaw['mime_type']);

        $photo = new LetterPhoto([
            'storage_driver' => CloudinaryPhotoStorageService::DRIVER_CLOUDINARY,
            'storage_public_id' => 'dearfuture/letters/df_uploaded_img',
            'storage_resource_type' => 'image',
            'storage_format' => 'png',
            'mime_type' => 'image/png',
        ]);

        $downloaded = $service->downloadPhotoBytes($photo);
        $this->assertSame('PNG-RAW-BYTES', $downloaded['bytes']);
        $this->assertSame('image/png', $downloaded['mime_type']);

        $service->deleteAsset(CloudinaryPhotoStorageService::DRIVER_CLOUDINARY, 'dearfuture/letters/df_uploaded_img', 'image');
        $service->deleteAsset(CloudinaryPhotoStorageService::DRIVER_CLOUDINARY, 'dearfuture/letters/df_locked_blob.bin', 'raw');

        Http::assertSent(static fn (Request $request): bool => $request->url() === 'https://api.cloudinary.com/v1_1/demo-cloud/image/destroy'
            && $request['type'] === 'authenticated'
            && $request['invalidate'] === 'true'
            && $request['public_id'] === 'dearfuture/letters/df_uploaded_img');
    }

    public function test_local_private_disk_fallback_works_when_cloudinary_env_is_blank(): void
    {
        Storage::fake('local');
        config()->set('dearfuture.photos.cloudinary', [
            'cloud_name' => '',
            'api_key' => '',
            'api_secret' => '',
            'folder' => 'dearfuture/letters',
        ]);

        $service = new CloudinaryPhotoStorageService;
        $this->assertFalse($service->isCloudinaryConfigured());

        $file = UploadedFile::fake()->image('local-memory.jpg', 80, 60);
        $stored = $service->uploadStandardPhoto($file);

        $this->assertSame(PhotoStorageDriver::Local, $stored['storage_driver']);
        Storage::disk('local')->assertExists($stored['storage_public_id']);

        $photo = new LetterPhoto($stored);
        $downloaded = $service->downloadPhotoBytes($photo);
        $this->assertNotEmpty($downloaded['bytes']);

        $service->deleteAsset(CloudinaryPhotoStorageService::DRIVER_LOCAL, $stored['storage_public_id'], 'image');
        Storage::disk('local')->assertMissing($stored['storage_public_id']);
    }
}
