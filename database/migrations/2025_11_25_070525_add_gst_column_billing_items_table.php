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
        Schema::table('billing_items', function (Blueprint $table) {
            $table->string('qty_price')->nullable()->after('price');
            $table->string('gst_price')->nullable()->after('qty_price');
            $table->string('total')->nullable()->after('gst_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('billing_items', function (Blueprint $table) {
            $table->dropColumn(['qty_price', 'gst_price','total']);
        });
    }
};
