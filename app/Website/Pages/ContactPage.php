<?php

declare(strict_types=1);

namespace App\Website\Pages;

final class ContactPage extends LookPage
{
    public function name(): string
    {
        return __('website-looks.nav.contact');
    }

    public function slug(): string
    {
        return 'contact';
    }

    public function sections(): array
    {
        return [
            $this->intro('contact.intro'),
            $this->contact(),
            $this->faq(['align' => 'center']),
        ];
    }
}
