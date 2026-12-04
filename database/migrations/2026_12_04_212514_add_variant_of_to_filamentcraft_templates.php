<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('filamentcraft_templates', function (Blueprint $table): void {
            $table->string('variant_of')->nullable();
            $table->index(['site_id', 'variant_of'], 'filamentcraft_templates_site_variant_index');
        });
    }

    public function down(): void
    {
        Schema::table('filamentcraft_templates', function (Blueprint $table): void {
            $table->dropIndex('filamentcraft_templates_site_variant_index');
            $table->dropColumn('variant_of');
        });
    }
};
