<?php

declare(strict_types=1);

namespace App\Website\Pages;

final class AboutPage extends LookPage
{
    public function name(): string
    {
        return __('website-looks.nav.about');
    }

    public function slug(): string
    {
        return 'about';
    }

    public function sections(): array
    {
        return [
            $this->intro('about.intro'),
            $this->story(['label' => '', 'url' => '']),
            $this->features('about.values', ['layout' => 'minimal', 'columns' => '3', 'align' => 'start']),
            $this->cta(),
        ];
    }
}
