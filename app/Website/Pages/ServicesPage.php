<?php

declare(strict_types=1);

namespace App\Website\Pages;

final class ServicesPage extends LookPage
{
    public function name(): string
    {
        return __('website-looks.nav.services');
    }

    public function slug(): string
    {
        return 'services';
    }

    public function sections(): array
    {
        return [
            $this->intro('services.intro'),
            $this->features('features', ['eyebrow' => '', 'title' => '', 'intro' => '', 'layout' => 'bands', 'columns' => '3']),
            $this->steps(['layout' => 'stack']),
            $this->faq(),
            $this->cta(),
        ];
    }
}
