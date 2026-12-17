<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('projects')) {
            return;
        }

        $hasFeatured = Schema::hasColumn('projects', 'is_featured');
        $hasVisible = Schema::hasColumn('projects', 'is_visible');

        if ($hasFeatured && $hasVisible) {
            return;
        }

        Schema::table('projects', function (Blueprint $table) use ($hasFeatured, $hasVisible) {
            if (! $hasFeatured) {
                $table->boolean('is_featured')->default(false);
            }

            if (! $hasVisible) {
                $table->boolean('is_visible')->default(true);
            }
        });
    }

    public function down(): void
    {
        // Preserve visibility flags added to the existing Railway projects table.
    }
};
