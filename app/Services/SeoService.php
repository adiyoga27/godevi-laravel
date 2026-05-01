<?php

namespace App\Services;

class SeoService
{
    protected array $data = [];

    public function set(
        string $title,
        string $description,
        ?string $image = null,
        string $type = 'website',
        array $jsonLd = []
    ): void {
        $this->data = [
            'title'       => $title . ' | GODEVI',
            'description' => substr(strip_tags($description), 0, 160),
            'image'       => $image ? asset('storage/' . $image) : asset('images/og-default.jpg'),
            'url'         => url()->current(),
            'type'        => $type,
            'jsonLd'      => $jsonLd,
        ];

        view()->share('seo', $this->data);
    }

    public function get(): array
    {
        return $this->data;
    }
}
