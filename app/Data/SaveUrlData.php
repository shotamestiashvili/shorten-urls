<?php

namespace App\Data;

class SaveUrlData
{
    public function __construct(
        public string $originalUrl,
        public string $shortenUrl,
    )
    {
    }
}
