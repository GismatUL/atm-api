<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')
                ->constrained('accounts')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('currency_id')
                ->constrained()
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->decimal('amount', 15, 2)
                ->comment('Çıxarılan məbləğ');
            $table->string('type')
                ->default('withdrawal')
                ->comment('Əməliyyat növü');
            $table->string('status')
                ->default('success')
                ->comment('Əməliyyat statusu: success, failed, deleted');
            $table->string('failure_reason')
                ->nullable()
                ->comment('Uğursuz əməliyyatın səbəbi');
            $table->foreignId('deleted_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('deleted_at')
                ->nullable()
                ->comment('Əməliyyatın silinmə tarixi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
