<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('recruitments') && ! Schema::hasColumn('recruitments', 'deadline')) {
            Schema::table('recruitments', function (Blueprint $table) {
                $table->date('deadline')->nullable();
            });
        }

        if (! Schema::hasTable('projects')) {
            return;
        }

        $columns = Schema::getColumnListing('projects');

        Schema::table('projects', function (Blueprint $table) use ($columns) {
            if (! in_array('title', $columns, true)) {
                $table->string('title')->nullable();
            }
            if (! in_array('slug', $columns, true)) {
                $table->string('slug')->nullable();
            }
            if (! in_array('category', $columns, true)) {
                $table->string('category')->default('steel');
            }
            if (! in_array('year', $columns, true)) {
                $table->unsignedSmallInteger('year')->default(2018);
            }
            if (! in_array('scale_value', $columns, true)) {
                $table->decimal('scale_value', 10, 2)->nullable();
            }
            if (! in_array('scale_unit', $columns, true)) {
                $table->string('scale_unit')->nullable();
            }
            if (! in_array('work_detail', $columns, true)) {
                $table->string('work_detail')->nullable();
            }
            if (! in_array('software', $columns, true)) {
                $table->string('software')->nullable();
            }
            if (! in_array('description', $columns, true)) {
                $table->text('description')->nullable();
            }
            if (! in_array('thumbnail', $columns, true)) {
                $table->string('thumbnail')->nullable();
            }
            if (! in_array('created_at', $columns, true)) {
                $table->timestamp('created_at')->nullable();
            }
            if (! in_array('updated_at', $columns, true)) {
                $table->timestamp('updated_at')->nullable();
            }
        });

        $columns = Schema::getColumnListing('projects');
        $hasLegacyName = in_array('name', $columns, true);
        $hasLegacyScale = in_array('scale', $columns, true);

        foreach (DB::table('projects')->get() as $project) {
            $values = [];
            $title = $project->title ?: ($hasLegacyName ? ($project->name ?? null) : null);
            $title ??= 'Dự án '.$project->id;

            if (! $project->title) {
                $values['title'] = $title;
            }
            if (! $project->slug) {
                $values['slug'] = Str::slug($title) ?: 'du-an-'.$project->id;
            }
            if ($project->scale_value === null && $hasLegacyScale && preg_match('/\d+(?:[.,]\d+)?/', (string) $project->scale, $matches)) {
                $values['scale_value'] = str_replace(',', '.', $matches[0]);
                $values['scale_unit'] = preg_match('/m\s*[²2]/iu', (string) $project->scale) ? 'm2' : 'tan';
            }

            if ($values !== []) {
                DB::table('projects')->where('id', $project->id)->update($values);
            }
        }
    }

    public function down(): void
    {
        // Keep reconciled legacy data and columns on Railway.
    }
};
