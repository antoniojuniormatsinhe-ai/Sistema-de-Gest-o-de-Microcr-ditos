<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->boolean('whatsapp_reminder_consent')->default(false);
            $table->timestamp('whatsapp_reminder_consent_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn(['whatsapp_reminder_consent', 'whatsapp_reminder_consent_at']);
        });
    }
};
