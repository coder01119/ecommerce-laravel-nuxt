<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add new column with the desired name
        Schema::table('attributes_values', function (Blueprint $table) {
            $table->string('value')->after('name');
        });

        // Copy data from old column to new column
        DB::statement('UPDATE attributes_values SET value = name');

        // Drop the old column
        Schema::table('attributes_values', function (Blueprint $table) {
            $table->dropColumn('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add the old column back
        Schema::table('attributes_values', function (Blueprint $table) {
            $table->string('name')->after('value');
        });

        // Copy data from new column to old column
        DB::statement('UPDATE attributes_values SET name = value');

        // Drop the new column
        Schema::table('attributes_values', function (Blueprint $table) {
            $table->dropColumn('value');
        });
    }
};
