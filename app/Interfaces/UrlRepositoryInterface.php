<?php

namespace App\Interfaces;

interface UrlRepositoryInterface
{
    public function findOriginalUrlByShortenUrl(string $shortenUrl): ?string;
}
