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
        if (Schema::hasTable('recruitments')) {
            return;
        }

        Schema::create('recruitments', function (Blueprint $table) {
           $table->id();
            $table->string('title');
            $table->string('location')->nullable();
            $table->unsignedTinyInteger('quantity')->nullable();
            $table->text('description')->nullable();
            $table->text('requirements')->nullable();
            $table->date('deadline')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration may adopt an existing production table; preserve its data.
    }
};
