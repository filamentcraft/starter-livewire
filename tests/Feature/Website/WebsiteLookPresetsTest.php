<?php

use App\Actions\Website\CreateWebsite;
use App\Models\User;
use App\Website\WebsiteLook;
use App\Website\WebsiteLookPreset;
use App\Website\WebsiteOverview;
use FilamentCraft\Ai\Support\Contrast;
use FilamentCraft\Support\ColorSchemes;
use FilamentCraft\Testing\ThemePresetTester;
use FilamentCraft\Theming\Presets\ThemePresetRegistry;

test('every look is a valid preset that renders each page', function (WebsiteLook $look) {
    ThemePresetTester::for(new WebsiteLookPreset($look))->assertStrict()->assertRendersEveryLocale();
})->with(WebsiteLook::cases());

test('every look authors all color tokens with readable text', function (WebsiteLook $look) {
    $tokens = $look->tokens();

    expect(array_keys($tokens))->toEqualCanonicalizing(ColorSchemes::REQUIRED_TOKENS);

    foreach ($tokens as $name => $color) {
        if (str_starts_with($name, 'on-')) {
            expect(Contrast::ratio($color, $tokens[substr($name, 3)]))->toBeGreaterThanOrEqual(4.5, "{$look->value}: {$name}");
        }
    }
})->with(WebsiteLook::cases());

test('the editor offers the kit looks instead of the built-in presets', function () {
    expect(array_keys(app(ThemePresetRegistry::class)->all()))
        ->toBe(array_map(fn (WebsiteLook $look) => $look->value, WebsiteLook::cases()));
});

test('every look ships its photos and a card screenshot', function (WebsiteLook $look) {
    expect(public_path("images/themes/{$look->value}/hero.webp"))->toBeFile()
        ->and(public_path("images/themes/{$look->value}/story.webp"))->toBeFile()
        ->and(public_path($look->screenshot()))->toBeFile()
        ->and(public_path("images/themes/{$look->value}/CREDITS.md"))->toBeFile();
})->with(WebsiteLook::cases());

test('a new team website carries the team name and no demo copy', function (WebsiteLook $look) {
    $team = User::factory()->create()->currentTeam;
    $team->update(['name' => 'Harbour Lane']);

    $this->get(route('website.public', ['tenantSlug' => $team->slug]))->assertNotFound();

    app(CreateWebsite::class)->handle($team, $look);

    expect(app(WebsiteOverview::class)->currentLook($team->website()))->toBe($look);

    foreach (['', '/services', '/about', '/contact'] as $path) {
        $this->get(route('website.public', ['tenantSlug' => $team->slug]).$path)
            ->assertOk()
            ->assertSee('Harbour Lane')
            ->assertDontSee(['Acme', 'Northwind', 'Get started', 'Start free trial', 'See how it works']);
    }
})->with(WebsiteLook::cases());
