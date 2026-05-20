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
        Schema::create('audit_trails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->string('action')
                ->comment('İcra edilən əməliyyat: created, updated, deleted, withdrawal');
            $table->string('model_type')
                ->nullable()
                ->comment('Dəyişiklik edilən model');
            $table->unsignedBigInteger('model_id')
                ->nullable()
                ->comment('Dəyişiklik edilən modelin ID-si');
            $table->json('old_values')
                ->nullable()
                ->comment('Dəyişiklikdən əvvəlki məlumatlar');
            $table->json('new_values')
                ->nullable()
                ->comment('Dəyişiklikdən sonrakı məlumatlar');
            $table->string('ip_address')
                ->nullable()
                ->comment('İstifadəçinin IP ünvanı');
            $table->text('user_agent')
                ->nullable()
                ->comment('İstifadəçinin brauzer və cihaz məlumatı');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_trails');
    }
};
