<?php

namespace App\Actions\Website;

use App\Website\WebsiteLook;
use App\Website\WebsiteLookPreset;
use FilamentCraft\Enums\ThemeApplyMode;
use FilamentCraft\Models\Site;
use FilamentCraft\Theming\Presets\ThemePresetApplier;
use FilamentCraft\Theming\Presets\ThemePresetCatalog;

class ChangeWebsiteLook
{
    public function __construct(
        private ThemePresetApplier $applier,
        private ThemePresetCatalog $catalog,
    ) {
        //
    }

    /**
     * Switch the site's colors, fonts and shapes to a look, keeping its pages. Leaves a restore point.
     */
    public function handle(Site $site, WebsiteLook $look): void
    {
        $this->applier->apply($site, new WebsiteLookPreset($look), ThemeApplyMode::Style);
    }

    /**
     * Roll back the latest look change, made here or in the editor's Themes panel.
     */
    public function undo(Site $site): bool
    {
        $snapshot = $this->catalog->latestRestorable($site);

        if ($snapshot === null) {
            return false;
        }

        $this->applier->restore($snapshot);

        return true;
    }
}
