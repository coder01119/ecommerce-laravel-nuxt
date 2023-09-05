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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("billing_customer_id");
            $table->unsignedBigInteger("shipping_customer_id");
            $table->timestamp("date_start")->default(\DB::raw('CURRENT_TIMESTAP'));
            $table->timestamp("date_end")->default(\DB::raw('CURRENT_TIMESTAP'));;
            $table->unsignedBigInteger("status_id")->nullable();
            $table->double("total");
            $table->timestamps();

            $table->foreign("billing_customer_id")->references('id')->on("customers")->onUpdate("cascade")->onDelete("cascade");
            $table->foreign("shipping_customer_id")->references('id')->on("customers")->onUpdate("cascade")->onDelete("cascade");
            $table->foreign("status_id")->references('id')->on("orders_statuses")->onUpdate("cascade")->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};