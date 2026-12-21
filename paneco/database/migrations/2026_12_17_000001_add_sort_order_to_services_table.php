<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('services') || Schema::hasColumn('services', 'sort_order')) {
            return;
        }

        Schema::table('services', function (Blueprint $table) {
            $table->unsignedInteger('sort_order')->default(0);
        });
    }

    public function down(): void
    {
        // Preserve ordering data added to the existing Railway services table.
    }
};
