<?php

declare(strict_types=1);

namespace App\Website;

enum WebsiteLook: string
{
    case Studio = 'studio';
    case Practice = 'practice';
    case Workshop = 'workshop';
    case Local = 'local';

    /**
     * The look a new team's website starts with.
     */
    public static function default(): self
    {
        return self::Studio;
    }

    public function label(): string
    {
        return __("website-looks.{$this->value}.name");
    }

    public function description(): string
    {
        return __("website-looks.{$this->value}.description");
    }

    /**
     * Every color token a scheme needs, each `on-*` readable on its pair at 4.5:1 or better.
     *
     * @return array<string, string>
     */
    public function tokens(): array
    {
        return match ($this) {
            self::Studio => [
                'background' => '#fafaf9', 'on-background' => '#111318',
                'surface' => '#ffffff', 'on-surface' => '#111318',
                'surface-alt' => '#eef0f6', 'on-surface-alt' => '#111318',
                'primary' => '#2f3bd6', 'on-primary' => '#ffffff',
                'secondary' => '#e3e6fb', 'on-secondary' => '#151a5c',
                'accent' => '#b93a1d', 'on-accent' => '#ffffff',
                'neutral' => '#4b5160', 'on-neutral' => '#ffffff',
                'info' => '#1d4ed8', 'on-info' => '#ffffff',
                'success' => '#166534', 'on-success' => '#ffffff',
                'warning' => '#92400e', 'on-warning' => '#ffffff',
                'danger' => '#b91c1c', 'on-danger' => '#ffffff',
            ],
            self::Practice => [
                'background' => '#f6f7f4', 'on-background' => '#1b2a2b',
                'surface' => '#ffffff', 'on-surface' => '#1b2a2b',
                'surface-alt' => '#e7ece8', 'on-surface-alt' => '#1b2a2b',
                'primary' => '#1f4e5a', 'on-primary' => '#ffffff',
                'secondary' => '#dbe6e3', 'on-secondary' => '#16343b',
                'accent' => '#7a5a22', 'on-accent' => '#ffffff',
                'neutral' => '#4f5d5c', 'on-neutral' => '#ffffff',
                'info' => '#1d4ed8', 'on-info' => '#ffffff',
                'success' => '#166534', 'on-success' => '#ffffff',
                'warning' => '#92400e', 'on-warning' => '#ffffff',
                'danger' => '#b91c1c', 'on-danger' => '#ffffff',
            ],
            self::Workshop => [
                'background' => '#f7f1e8', 'on-background' => '#2a1d14',
                'surface' => '#fffbf5', 'on-surface' => '#2a1d14',
                'surface-alt' => '#ece1d1', 'on-surface-alt' => '#2a1d14',
                'primary' => '#a8401b', 'on-primary' => '#ffffff',
                'secondary' => '#f0d9c4', 'on-secondary' => '#4a2412',
                'accent' => '#3f5a3a', 'on-accent' => '#ffffff',
                'neutral' => '#5e5045', 'on-neutral' => '#ffffff',
                'info' => '#1d4ed8', 'on-info' => '#ffffff',
                'success' => '#2f6b2b', 'on-success' => '#ffffff',
                'warning' => '#92400e', 'on-warning' => '#ffffff',
                'danger' => '#b91c1c', 'on-danger' => '#ffffff',
            ],
            self::Local => [
                'background' => '#fffaf3', 'on-background' => '#23201c',
                'surface' => '#ffffff', 'on-surface' => '#23201c',
                'surface-alt' => '#f6ecdd', 'on-surface-alt' => '#23201c',
                'primary' => '#1f6f50', 'on-primary' => '#ffffff',
                'secondary' => '#dcefe5', 'on-secondary' => '#15402f',
                'accent' => '#9a4f0e', 'on-accent' => '#ffffff',
                'neutral' => '#5c554c', 'on-neutral' => '#ffffff',
                'info' => '#1d4ed8', 'on-info' => '#ffffff',
                'success' => '#166534', 'on-success' => '#ffffff',
                'warning' => '#92400e', 'on-warning' => '#ffffff',
                'danger' => '#b91c1c', 'on-danger' => '#ffffff',
            ],
        };
    }

    /**
     * Studio theme settings: fonts are Bunny Fonts slugs, radii in pixels.
     *
     * @return array<string, mixed>
     */
    public function style(): array
    {
        return match ($this) {
            self::Studio => ['heading_font' => 'bricolage-grotesque', 'default_font' => 'inter', 'heading_scale' => 1.4, 'button_radius' => 10, 'box_radius' => 16],
            self::Practice => ['heading_font' => 'source-serif-4', 'default_font' => 'figtree', 'heading_scale' => 1.3, 'button_radius' => 6, 'box_radius' => 8],
            self::Workshop => ['heading_font' => 'archivo', 'default_font' => 'work-sans', 'heading_scale' => 1.35, 'button_radius' => 2, 'box_radius' => 3, 'button_uppercase' => true],
            self::Local => ['heading_font' => 'young-serif', 'default_font' => 'dm-sans', 'heading_scale' => 1.3, 'button_radius' => 24, 'box_radius' => 20],
        };
    }

    /**
     * Root-relative URL of a bundled photo role, or '' when the file is missing.
     */
    public function photo(string $role): string
    {
        $path = "images/themes/{$this->value}/{$role}.webp";

        return is_file(public_path($path)) ? "/{$path}" : '';
    }

    public function screenshot(): string
    {
        return "images/themes/{$this->value}/home.webp";
    }
}
