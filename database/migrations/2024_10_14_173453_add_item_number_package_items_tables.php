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
        Schema::table('product_reserve_items', function (Blueprint $table) {
            $table->string("item_number", 255)->nullable();
        });

        Schema::table('product_packing_items', function (Blueprint $table) {
            $table->string("item_number", 255)->nullable();
        });

        Schema::table('shipping_method_packing_items', function (Blueprint $table) {
            $table->string("item_number", 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};