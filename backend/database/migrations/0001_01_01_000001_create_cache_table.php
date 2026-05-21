<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Note: Cache tables are not needed as cache driver is set to 'null'
     */
    public function up(): void
    {
        // Cache tables disabled
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Cache tables disabled
    }
};
