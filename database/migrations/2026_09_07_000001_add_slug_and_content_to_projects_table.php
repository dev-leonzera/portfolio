<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
            $table->longText('content')->nullable()->after('description');
            $table->longText('content_en')->nullable()->after('description_en');
        });

        // Preenche slugs para registros existentes
        $projects = DB::table('projects')->get();
        foreach ($projects as $project) {
            $baseSlug = Str::slug($project->title);
            $slug = $baseSlug ?: 'projeto-' . $project->id;
            
            // Garantir unicidade
            $count = DB::table('projects')->where('slug', $slug)->where('id', '!=', $project->id)->count();
            if ($count > 0) {
                $slug .= '-' . $project->id;
            }

            DB::table('projects')->where('id', $project->id)->update(['slug' => $slug]);
        }

        // Torna a coluna slug única
        Schema::table('projects', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'content', 'content_en']);
        });
    }
};
