<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opt_out_emails', function (Blueprint $table): void {
            $table->id();
            $table->char('email_hash', 64)->unique();
            $table->string('masked_email', 255);
            $table->timestamp('opted_out_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opt_out_emails');
    }
};
