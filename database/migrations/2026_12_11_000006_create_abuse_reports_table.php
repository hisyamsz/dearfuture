<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('abuse_reports', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('letter_id')->nullable()->constrained('letters')->nullOnDelete();
            $table->string('letter_reference_code', 32);
            $table->char('reporter_email_hash', 64)->index();
            $table->char('sender_email_hash', 64)->index();
            $table->string('reason', 64);
            $table->string('note', 500)->nullable();
            $table->string('status', 24)->default('open');
            $table->foreignId('reviewed_by_admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('abuse_reports');
    }
};
