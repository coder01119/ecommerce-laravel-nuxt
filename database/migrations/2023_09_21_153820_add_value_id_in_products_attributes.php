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
        Schema::table('products_attributes', function (Blueprint $table) {
            $table->unsignedBigInteger("value_id");

            $table->foreign("value_id")->references("id")->on("attributes_values")->onUpdate("cascade")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products_attributres', function (Blueprint $table) {
            $table->dropForeign('value_id');
            $table->dropColumn("value_id");
        });
    }
};