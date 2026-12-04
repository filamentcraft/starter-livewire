<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('filamentcraft_media', 'source')) {
            return;
        }

        Schema::table('filamentcraft_media', function (Blueprint $table): void {
            $table->string('source', 64)->nullable();
            $table->string('source_id', 191)->nullable();
            $table->json('credit_json')->nullable();
            $table->index(['site_id', 'source', 'source_id']);
        });
    }

    public function down(): void
    {
        Schema::table('filamentcraft_media', function (Blueprint $table): void {
            $table->dropIndex(['site_id', 'source', 'source_id']);
            $table->dropColumn(['source', 'source_id', 'credit_json']);
        });
    }
};
