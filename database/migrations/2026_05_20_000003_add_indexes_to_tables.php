<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->index('status');
            $table->index('created_at');
        });

        Schema::table('audit_trails', function (Blueprint $table) {
            $table->index(['model_type', 'model_id']);
            $table->index('action');
            $table->index('created_at');
        });

        Schema::table('denominations', function (Blueprint $table) {
            $table->index(['currency_id', 'is_active', 'value']);
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('audit_trails', function (Blueprint $table) {
            $table->dropIndex(['model_type', 'model_id']);
            $table->dropIndex(['action']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('denominations', function (Blueprint $table) {
            $table->dropIndex(['currency_id', 'is_active', 'value']);
        });
    }
};