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
        Schema::create('order_item_attribute_value', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("order_item_id");
            $table->unsignedBigInteger("attribute_value_id");
            $table->timestamps();

            $table->foreign("order_item_id")->references("id")->on("order_items")->onUpdate("cascade")->onDelete("cascade");
            $table->foreign("attribute_value_id")->references("id")->on("attributes_values")->onUpdate("cascade")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_item_attribute_value');
    }
};