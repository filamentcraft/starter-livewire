<?php

declare(strict_types=1);

namespace App\Website;

use App\Website\Pages\AboutPage;
use App\Website\Pages\ContactPage;
use App\Website\Pages\HomePage;
use App\Website\Pages\ServicesPage;
use FilamentCraft\Blueprints\BlueprintRegion;
use FilamentCraft\Blueprints\BlueprintSection;
use FilamentCraft\Blueprints\Contracts\BindsToSite;
use FilamentCraft\Enums\RegionName;
use FilamentCraft\Models\Site;
use FilamentCraft\Sections\Builtin\FooterSection;
use FilamentCraft\Sections\Builtin\HeaderSection;
use FilamentCraft\Support\ColorSchemes;
use FilamentCraft\Theming\Presets\Contracts\ProvidesThemePresets;
use FilamentCraft\Theming\Presets\ThemePreset;

final class WebsiteLookPreset extends ThemePreset implements BindsToSite, ProvidesThemePresets
{
    private ?Site $site = null;

    public function __construct(public readonly WebsiteLook $look) {}

    /**
     * @return list<self>
     */
    public static function themePresets(): array
    {
        return array_map(static fn (WebsiteLook $look): self => new self($look), WebsiteLook::cases());
    }

    public function forSite(Site $site): static
    {
        $clone = clone $this;
        $clone->site = $site;

        return $clone;
    }

    public function slug(): string
    {
        return $this->look->value;
    }

    public function name(): string
    {
        return $this->look->label();
    }

    public function description(): string
    {
        return $this->look->description();
    }

    public function screenshots(): array
    {
        $screenshot = $this->look->screenshot();

        return is_file(public_path($screenshot)) ? [$screenshot] : [];
    }

    public function style(): array
    {
        return [
            'color_scheme' => $this->look->value,
            'schemes' => [$this->look->value => $this->look->tokens()],
            ...$this->look->style(),
        ];
    }

    public function pages(): array
    {
        return [
            new HomePage($this->look),
            new ServicesPage($this->look),
            new AboutPage($this->look),
            new ContactPage($this->look),
        ];
    }

    public function regions(): array
    {
        $brand = $this->site instanceof Site ? $this->site->name : $this->look->label();
        $links = [
            ['label' => __('website-looks.nav.services'), 'url' => '/services'],
            ['label' => __('website-looks.nav.about'), 'url' => '/about'],
            ['label' => __('website-looks.nav.contact'), 'url' => '/contact'],
        ];

        return [
            BlueprintRegion::make(RegionName::Header)->sections([
                BlueprintSection::make(HeaderSection::class)
                    ->settings([
                        'brand_text' => $brand,
                        'cta_enabled' => true,
                        'cta_label' => __('website-looks.nav.cta'),
                        'cta_url' => '/contact',
                        'scheme' => ColorSchemes::INHERIT,
                    ])
                    ->blocks(array_map(static fn (array $link, int $index): array => [
                        'id' => 'nav-'.($index + 1),
                        'type' => 'nav-link',
                        'settings' => $link,
                    ], $links, array_keys($links))),
            ]),
            BlueprintRegion::make(RegionName::Footer)->sections([
                BlueprintSection::make(FooterSection::class)
                    ->settings([
                        'brand' => $brand,
                        'description' => __("website-looks.{$this->look->value}.tagline"),
                        'copyright' => '© '.date('Y').' '.$brand,
                        'scheme' => ColorSchemes::INHERIT,
                    ])
                    ->blocks([
                        ['id' => 'pages', 'type' => 'column', 'settings' => [
                            'heading' => __('website-looks.footer.pages'),
                            'links' => [['label' => __('website-looks.nav.home'), 'url' => '/'], ...$links],
                        ]],
                        ['id' => 'contact', 'type' => 'text', 'settings' => [
                            'heading' => __('website-looks.footer.contact_heading'),
                            'text' => __('website-looks.footer.contact_text'),
                        ]],
                    ]),
            ]),
        ];
    }
}
