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
        Schema::table('quote_product_items', function (Blueprint $table) {
            $table->dropForeign("quote_product_items_product_id_foreign");
            $table->dropForeign("quote_product_items_quote_id_foreign");

            $table->foreign("quote_id")->references("id")->on("quotes")->onDelete("cascade")->onUpdate("cascade");
            $table->foreign("product_id")->references("id")->on("products")->onDelete("cascade")->onUpdate("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quote_product_items', function (Blueprint $table) {
            //
        });
    }
};