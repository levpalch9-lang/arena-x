<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'is_suspended')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->boolean('is_suspended')->default(false)->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'is_suspended')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropIndex(['is_suspended']);
                $table->dropColumn('is_suspended');
            });
        }
    }
};
