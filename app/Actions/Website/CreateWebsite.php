<?php

namespace App\Actions\Website;

use App\Models\Team;
use App\Website\WebsiteLook;
use App\Website\WebsiteLookPreset;
use FilamentCraft\Blueprints\SiteProvisioner;
use FilamentCraft\Models\Site;
use FilamentCraft\Seo\SiteSeoSettings;

class CreateWebsite
{
    public function __construct(private SiteProvisioner $provisioner)
    {
        //
    }

    /**
     * Provision the team's website, live, from one of the kit's looks.
     */
    public function handle(Team $team, WebsiteLook $look): Site
    {
        if ($site = $team->website()) {
            return $site;
        }

        $site = $this->provisioner->provision(new WebsiteLookPreset($look), $team, $team->name, $team->slug);

        SiteSeoSettings::write($site, [
            'description' => __("website-looks.{$look->value}.tagline"),
            'og_image' => $look->photo('hero') ?: null,
        ]);

        return $site;
    }
}
