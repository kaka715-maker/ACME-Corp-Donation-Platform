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
        // First, update any campaigns with 'cancelled' status to 'completed'
        DB::table('campaigns')
            ->where('status', 'cancelled')
            ->update(['status' => 'completed']);

        // Then modify the enum to remove 'cancelled'
        DB::statement("ALTER TABLE campaigns MODIFY COLUMN status ENUM('draft', 'pending', 'active', 'paused', 'completed') DEFAULT 'draft'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add back the 'cancelled' option
        DB::statement("ALTER TABLE campaigns MODIFY COLUMN status ENUM('draft', 'pending', 'active', 'paused', 'completed', 'cancelled') DEFAULT 'draft'");
    }
};
