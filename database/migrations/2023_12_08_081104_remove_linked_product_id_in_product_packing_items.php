<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migration.
     */
    public function up()
    {
        Schema::table('product_packing_items', function (Blueprint $table) {
            $table->dropForeign(['linked_product_id']);
            $table->dropColumn('linked_product_id');
        });
    }

    /**
     * Reverse the migration.
     */
    public function down()
    {
        Schema::table('product_packing_items', function (Blueprint $table) {
            $table->unsignedBigInteger('linked_product_id')->nullable();
            $table->foreign('linked_product_id')->references('id')->on('products');
        });
    }
};
