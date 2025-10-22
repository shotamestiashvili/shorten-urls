<?php

namespace App\Actions\Url;

use App\Data\CreateUrlData;
use App\Data\SaveUrlData;

class CreateShortenAction
{
    public function __construct(
        private SaveUrlAction $saveUrlAction
    )
    {
    }

    public function execute(CreateUrlData $dto, int $shortenLength = 6): string
    {
        $shortenUrl = $this->generateShortenUrl($dto->originalUrl, $shortenLength);

        $this->saveUrl($shortenUrl, $dto->originalUrl);

        $url = env('APP_URL') . '/' . $shortenUrl;

        return $url;
    }

    private function generateShortenUrl(string $originalUrl, int $shortenLength): string
    {
        $hashedUrl = md5($originalUrl);

        return substr($hashedUrl, 0, $shortenLength);
    }

    private function saveUrl(string $shortenUrl, string $originalUrl): void
    {
        $this->saveUrlAction->execute(new SaveUrlData($originalUrl, $shortenUrl));
    }
}
