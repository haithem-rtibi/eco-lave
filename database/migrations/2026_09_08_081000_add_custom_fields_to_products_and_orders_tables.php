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
        Schema::table('products', function (Blueprint $table) {
            $table->json('custom_fields')->nullable()->after('type');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->json('custom_fields')->nullable()->after('notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('custom_fields');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('custom_fields');
        });
    }
};
