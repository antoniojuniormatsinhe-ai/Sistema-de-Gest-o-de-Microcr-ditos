<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('whatsapp_notification_logs', function (Blueprint $table) {
            $table->string('notification_type')->nullable()->after('status');
            $table->string('reminder_key')->nullable()->unique()->after('notification_type');
        });
    }

    public function down(): void
    {
        Schema::table('whatsapp_notification_logs', function (Blueprint $table) {
            $table->dropUnique(['reminder_key']);
            $table->dropColumn(['notification_type', 'reminder_key']);
        });
    }
};
