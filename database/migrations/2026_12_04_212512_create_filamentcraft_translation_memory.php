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
        Schema::create('filamentcraft_translation_memory', function (Blueprint $table): void {
            Keys::id($table);
            Keys::foreignId($table, 'site_id')->constrained('filamentcraft_sites')->cascadeOnDelete();
            $table->string('source_locale', 16);
            $table->string('target_locale', 16);
            $table->char('source_hash', 64);
            $table->text('source_text');
            $table->text('target_text');
            $table->timestamps();

            $table->unique(['site_id', 'source_locale', 'target_locale', 'source_hash'], 'filamentcraft_translation_memory_lookup');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('filamentcraft_translation_memory');
    }
};
