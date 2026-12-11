<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blocked_emails', function (Blueprint $table): void {
            $table->id();
            $table->string('type', 24);
            $table->string('value', 255);
            $table->string('masked_label', 255)->nullable();
            $table->string('reason', 255)->nullable();
            $table->foreignId('created_by_admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamps();

            $table->unique(['type', 'value'], 'blocked_emails_type_value_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blocked_emails');
    }
};
