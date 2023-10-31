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
        Schema::table('order_statuses_history', function (Blueprint $table) {
            $table->dropForeign(["order_id"]);
            $table->dropForeign(["status_id"]);

            $table->foreign("order_id")->references("id")->on("orders")->onDelete("cascade")->onUpdate("cascade");
            $table->foreign("status_id")->references("id")->on("orders_statuses")->onDelete("cascade")->onUpdate("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_statuses_history', function (Blueprint $table) {
            $table->dropForeign(["order_id"]);
            $table->dropForeign(["status_id"]);

            $table->dropColumn("order_id");
            $table->dropColumn("status_id");
        });
    }
};