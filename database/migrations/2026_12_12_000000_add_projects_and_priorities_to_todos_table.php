<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::table('todos', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
            $table->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('priority')->default(1);
            $table->index(['project_id', 'priority']);
        });
    }

    public function down(): void
    {
        if (DB::table('todos')->whereNull('user_id')->exists()) {
            throw new RuntimeException(
                'Assign every task to a user before rolling back the projects and priorities migration.',
            );
        }

        Schema::table('todos', function (Blueprint $table) {
            $table->dropForeign(['project_id']);
            $table->dropIndex(['project_id', 'priority']);
            $table->dropColumn(['project_id', 'priority']);
            $table->foreignId('user_id')->nullable(false)->change();
        });

        Schema::dropIfExists('projects');
    }
};
