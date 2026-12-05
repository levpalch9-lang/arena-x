<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tournaments') && ! Schema::hasColumn('tournaments', 'cover_url')) {
            Schema::table('tournaments', function (Blueprint $table): void {
                $table->text('cover_url')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tournaments') && Schema::hasColumn('tournaments', 'cover_url')) {
            Schema::table('tournaments', function (Blueprint $table): void {
                $table->dropColumn('cover_url');
            });
        }
    }
};
