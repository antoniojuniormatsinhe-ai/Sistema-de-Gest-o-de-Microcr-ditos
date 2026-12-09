<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->index(['user_id', 'name'], 'clients_user_name_idx');
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->index(['client_id', 'created_at'], 'loans_client_created_idx');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->index(['created_at', 'loan_id'], 'transactions_created_loan_idx');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex('transactions_created_loan_idx');
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->dropIndex('loans_client_created_idx');
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->dropIndex('clients_user_name_idx');
        });
    }
};
