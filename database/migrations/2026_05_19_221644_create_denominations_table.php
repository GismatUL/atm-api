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
        Schema::create('denominations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('currency_id')
                ->constrained('currencies')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->unsignedInteger('value')
                ->comment('Əskinazın nominal dəyəri');
            $table->unsignedInteger('quantity')
                ->default(0)
                ->comment('ATM-də mövcud olan əskinaz sayı');
            $table->boolean('is_active')
                ->default(true)
                ->comment('Əskinazın aktiv olub-olmaması');
            $table->unique(['currency_id', 'value']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('denominations');
    }
};
