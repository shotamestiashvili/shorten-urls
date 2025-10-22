<?php

namespace App\Repositories;

use App\Interfaces\UrlRepositoryInterface;

class UrlRepository implements UrlRepositoryInterface
{

    public function findOriginalUrlByShortenUrl(string $shortenUrl): ?string
    {
        return \App\Models\Url::query()
            ->where('shorten_url', $shortenUrl)
            ->first()
            ->original_url;
    }
}
