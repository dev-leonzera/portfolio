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
        Schema::table('projects', function (Blueprint $table) {
            $table->unsignedBigInteger('github_repo_id')->nullable()->unique()->after('id');
            $table->string('github_repo_name')->nullable()->after('github_repo_id');
            $table->boolean('is_visible')->default(false)->index()->after('order');
            $table->unsignedInteger('stars_count')->default(0)->after('is_visible');
            $table->unsignedInteger('forks_count')->default(0)->after('stars_count');
        });

        // Marca projetos já existentes como visíveis para preservar a exibição atual
        DB::table('projects')->update(['is_visible' => true]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'github_repo_id',
                'github_repo_name',
                'is_visible',
                'stars_count',
                'forks_count',
            ]);
        });
    }
};
