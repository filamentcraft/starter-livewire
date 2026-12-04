<?php

declare(strict_types=1);

namespace App\Website\Pages;

use App\Website\WebsiteLook;

final class HomePage extends LookPage
{
    public function name(): string
    {
        return __('website-looks.nav.home');
    }

    public function slug(): string
    {
        return 'home';
    }

    public function isHomepage(): bool
    {
        return true;
    }

    public function sections(): array
    {
        return match ($this->look) {
            WebsiteLook::Studio => [
                $this->hero('hero', ['layout' => 'editorial', 'density' => 'airy']),
                $this->features('features', ['layout' => 'cards', 'columns' => '3', 'align' => 'start', 'icon_style' => 'tile']),
                $this->story(),
                $this->steps(['layout' => 'row', 'columns' => '3']),
                $this->cta(['layout' => 'banner', 'align' => 'start']),
            ],
            WebsiteLook::Practice => [
                $this->hero('hero', ['layout' => 'spotlight', 'content_align' => 'start', 'media_mode' => $this->look->photo('hero') === '' ? 'none' : 'start']),
                $this->features('features', ['layout' => 'minimal', 'columns' => '3', 'align' => 'start', 'icon_style' => 'large']),
                $this->story(['media_placement' => $this->look->photo('story') === '' ? 'none' : 'end']),
                $this->faq(['align' => 'center']),
                $this->cta(['layout' => 'split']),
            ],
            WebsiteLook::Workshop => [
                $this->hero('hero', ['layout' => 'spotlight', 'content_align' => 'start', 'shape' => 'clean']),
                $this->features('features', ['layout' => 'cards', 'columns' => '3', 'align' => 'start', 'icon_style' => 'solid', 'shape' => 'wireframe']),
                $this->steps(['layout' => 'row', 'columns' => '3', 'shape' => 'clean']),
                $this->story(['shape' => 'clean']),
                $this->cta(['layout' => 'center', 'shape' => 'clean']),
            ],
            WebsiteLook::Local => [
                $this->hero('hero', ['layout' => 'editorial', 'content_align' => 'start']),
                $this->features('features', ['layout' => 'cards', 'columns' => '3', 'align' => 'center', 'center_items' => true]),
                $this->story(),
                $this->faq(),
                $this->cta(['layout' => 'center']),
            ],
        };
    }
}
