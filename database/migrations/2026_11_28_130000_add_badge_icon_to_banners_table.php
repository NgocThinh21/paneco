<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('banners', 'badge_icon')) {
            return;
        }

        Schema::table('banners', function (Blueprint $table) {
            $table->string('badge_icon', 80)->nullable()->after('badge_text');
        });
    }

    public function down(): void
    {
        // Preserve a column that may have existed before Laravel tracked this migration.
    }
};
