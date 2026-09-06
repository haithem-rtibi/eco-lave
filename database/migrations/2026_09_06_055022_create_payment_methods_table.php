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
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // 'd17', 'sobflous', 'bank_transfer', 'cod'
            $table->string('name');
            $table->string('subtitle')->nullable(); // e.g. "Paiement instantané via La Poste Tunisienne"
            $table->string('account_number')->nullable(); // e.g. D17 Card/Phone or RIB
            $table->string('account_name')->nullable();
            $table->text('instructions')->nullable();
            $table->string('badge')->nullable(); // e.g. "Recommandé"
            $table->boolean('requires_screenshot')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
