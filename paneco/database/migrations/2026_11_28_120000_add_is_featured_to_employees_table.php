<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('employees', 'is_featured')) {
            return;
        }

        Schema::table('employees', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false)->after('is_visible');
        });
    }

    public function down(): void
    {
        // Preserve a column that may have existed before Laravel tracked this migration.
    }
};
