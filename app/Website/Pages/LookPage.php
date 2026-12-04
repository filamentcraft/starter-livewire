<?php

declare(strict_types=1);

namespace App\Website\Pages;

use App\Website\WebsiteLook;
use FilamentCraft\Blueprints\AbstractBlueprint;
use FilamentCraft\Blueprints\BlueprintSection;
use FilamentCraft\Sections\Builtin\ContactSection;
use FilamentCraft\Sections\Builtin\CtaSection;
use FilamentCraft\Sections\Builtin\FaqSection;
use FilamentCraft\Sections\Builtin\FeaturesSection;
use FilamentCraft\Sections\Builtin\HeroSection;
use FilamentCraft\Sections\Builtin\ImageTextSection;
use FilamentCraft\Sections\Builtin\StepsSection;
use FilamentCraft\Support\ColorSchemes;
use Illuminate\Support\Facades\Lang;

/**
 * Section builders shared by every page of a look. Copy comes from lang/{locale}/website-looks.php:
 * the look's own key first, then the shared one.
 */
abstract class LookPage extends AbstractBlueprint
{
    public function __construct(protected readonly WebsiteLook $look) {}

    /**
     * @param  array<string, mixed>  $overrides
     */
    protected function hero(string $key, array $overrides = []): BlueprintSection
    {
        $photo = $this->look->photo('hero');

        return BlueprintSection::make(HeroSection::class)->settings([
            'eyebrow' => $this->text("{$key}.eyebrow"),
            'heading' => $this->text("{$key}.heading"),
            'subheading' => $this->text("{$key}.subheading"),
            'cta_enabled' => true,
            'cta_label' => $this->text("{$key}.cta"),
            'cta_url' => '/contact',
            'cta_secondary_label' => $this->text("{$key}.secondary"),
            'cta_secondary_url' => '/services',
            'supporting_text' => '',
            'bg_image' => $photo,
            'media_mode' => $photo === '' ? 'none' : 'end',
            'backdrop' => 'none',
            'heading_effect' => 'none',
            'rotating_words' => '',
            ...$this->inherit(),
            ...$overrides,
        ])->blocks([]);
    }

    /**
     * A short page intro without photo or buttons.
     *
     * @param  array<string, mixed>  $overrides
     */
    protected function intro(string $key, array $overrides = []): BlueprintSection
    {
        return BlueprintSection::make(HeroSection::class)->settings([
            'eyebrow' => $this->text("{$key}.eyebrow"),
            'heading' => $this->text("{$key}.heading"),
            'subheading' => $this->text("{$key}.subheading"),
            'cta_enabled' => false,
            'cta_label' => '',
            'cta_secondary_label' => '',
            'supporting_text' => '',
            'bg_image' => '',
            'media_mode' => 'none',
            'layout' => 'compact',
            'density' => 'comfortable',
            'backdrop' => 'none',
            'heading_effect' => 'none',
            'rotating_words' => '',
            ...$this->inherit(),
            ...$overrides,
        ])->blocks([]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    protected function features(string $key, array $overrides = []): BlueprintSection
    {
        return BlueprintSection::make(FeaturesSection::class)
            ->settings([
                'eyebrow' => $this->text("{$key}.eyebrow"),
                'title' => $this->text("{$key}.title"),
                'intro' => $this->text("{$key}.intro"),
                ...$this->inherit(),
                ...$overrides,
            ])
            ->blocks($this->blocks("{$key}.items", 'feature', static fn (array $item): array => [
                'icon' => $item['icon'],
                'eyebrow' => '',
                'title' => $item['title'],
                'description' => $item['description'],
                'stat' => '',
            ]));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    protected function story(array $overrides = []): BlueprintSection
    {
        $photo = $this->look->photo('story');

        return BlueprintSection::make(ImageTextSection::class)->settings([
            'eyebrow' => $this->text('story.eyebrow'),
            'title' => $this->text('story.title'),
            'body' => collect($this->items('story.body'))->map(fn (string $paragraph): string => '<p>'.e($paragraph).'</p>')->implode(''),
            'label' => $this->text('story.label'),
            'url' => '/about',
            'image' => $photo,
            'media_placement' => $photo === '' ? 'none' : 'start',
            ...$this->inherit(),
            ...$overrides,
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    protected function steps(array $overrides = []): BlueprintSection
    {
        return BlueprintSection::make(StepsSection::class)
            ->settings([
                'eyebrow' => $this->text('steps.eyebrow'),
                'title' => $this->text('steps.title'),
                'intro' => '',
                ...$this->inherit(),
                ...$overrides,
            ])
            ->blocks($this->blocks('steps.items', 'step', static fn (array $item): array => [
                'icon' => $item['icon'],
                'title' => $item['title'],
                'description' => $item['description'],
            ]));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    protected function faq(array $overrides = []): BlueprintSection
    {
        return BlueprintSection::make(FaqSection::class)
            ->settings([
                'eyebrow' => $this->text('faq.eyebrow'),
                'title' => $this->text('faq.title'),
                'intro' => '',
                ...$this->inherit(),
                ...$overrides,
            ])
            ->blocks($this->blocks('faq.items', 'item', static fn (array $item): array => [
                'question' => $item['question'],
                'answer' => $item['answer'],
            ]));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    protected function cta(array $overrides = []): BlueprintSection
    {
        return BlueprintSection::make(CtaSection::class)->settings([
            'badge' => '',
            'heading' => $this->text('cta.heading'),
            'subheading' => $this->text('cta.subheading'),
            'note' => '',
            'label' => $this->text('cta.label'),
            'url' => '/contact',
            'backdrop' => 'none',
            ...$this->inherit(),
            ...$overrides,
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    protected function contact(array $overrides = []): BlueprintSection
    {
        return BlueprintSection::make(ContactSection::class)->settings([
            'heading' => $this->text('contact.form.heading'),
            'subheading' => $this->text('contact.form.subheading'),
            'button_label' => $this->text('contact.form.button'),
            'success_message' => $this->text('contact.form.success'),
            ...$this->inherit(),
            ...$overrides,
        ]);
    }

    protected function text(string $key): string
    {
        $value = __($this->key($key));

        return is_string($value) ? $value : '';
    }

    /**
     * @return list<mixed>
     */
    protected function items(string $key): array
    {
        $items = __($this->key($key));

        return is_array($items) ? array_values($items) : [];
    }

    /**
     * @param  callable(array<string, string>): array<string, string>  $settings
     * @return list<array{id: string, type: string, settings: array<string, string>}>
     */
    protected function blocks(string $key, string $type, callable $settings): array
    {
        $items = $this->items($key);

        return array_map(static fn (array $item, int $index): array => [
            'id' => "{$type}-".($index + 1),
            'type' => $type,
            'settings' => $settings($item),
        ], $items, array_keys($items));
    }

    /**
     * @return array{scheme: string}
     */
    protected function inherit(): array
    {
        return ['scheme' => ColorSchemes::INHERIT];
    }

    private function key(string $key): string
    {
        $own = "website-looks.{$this->look->value}.{$key}";

        return Lang::has($own) ? $own : "website-looks.shared.{$key}";
    }
}
