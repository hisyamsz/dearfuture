<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('letter_photos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('letter_id')->constrained('letters')->cascadeOnDelete();
            $table->string('public_token', 40)->unique();
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->string('storage_driver', 24);
            $table->string('storage_public_id', 255);
            $table->string('storage_resource_type', 16);
            $table->string('storage_format', 16)->nullable();
            $table->string('mime_type', 64);
            $table->unsignedInteger('size_bytes');
            $table->boolean('is_client_encrypted')->default(false);
            $table->string('crypto_iv', 64)->nullable();
            $table->text('caption_encrypted')->nullable();
            $table->timestamps();

            $table->index(['letter_id', 'sort_order'], 'letter_photos_letter_order_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letter_photos');
    }
};
