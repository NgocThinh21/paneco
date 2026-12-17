<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('recruitments') && ! Schema::hasColumn('recruitments', 'is_active')) {
            Schema::table('recruitments', function (Blueprint $table) {
                $table->boolean('is_active')->default(true);
            });
        }

        if (Schema::hasTable('news')) {
            $hasPublishedAt = Schema::hasColumn('news', 'published_at');
            $hasIsVisible = Schema::hasColumn('news', 'is_visible');

            if (! $hasPublishedAt || ! $hasIsVisible) {
                Schema::table('news', function (Blueprint $table) use ($hasPublishedAt, $hasIsVisible) {
                    if (! $hasPublishedAt) {
                        $table->date('published_at')->nullable();
                    }

                    if (! $hasIsVisible) {
                        $table->boolean('is_visible')->default(true);
                    }
                });
            }
        }

        if (Schema::hasTable('partners') && ! Schema::hasColumn('partners', 'sort_order')) {
            Schema::table('partners', function (Blueprint $table) {
                $table->unsignedInteger('sort_order')->default(0);
            });
        }
    }

    public function down(): void
    {
        // Keep compatibility columns on existing Railway content tables.
    }
};
