<?php

declare(strict_types=1);

use FilamentCraft\Database\Keys;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('filamentcraft_template_slugs', function (Blueprint $table): void {
            Keys::id($table);
            Keys::foreignId($table, 'site_id')->constrained('filamentcraft_sites')->cascadeOnDelete();
            Keys::foreignId($table, 'template_id')->constrained('filamentcraft_templates')->cascadeOnDelete();
            $table->string('locale', 16);
            $table->string('slug', 190);
            $table->timestamps();

            $table->unique(['site_id', 'locale', 'slug'], 'filamentcraft_template_slugs_lookup');
            $table->unique(['template_id', 'locale'], 'filamentcraft_template_slugs_page_locale');
            $table->index(['site_id', 'slug'], 'filamentcraft_template_slugs_alias');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('filamentcraft_template_slugs');
    }
};
