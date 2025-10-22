<?php

namespace App\Actions\Url;

use App\Data\SaveUrlData;
use App\Models\Url;

class SaveUrlAction
{
    public function execute(SaveUrlData $dto): void
    {
        try {
            $model = new Url();
            $model->original_url = $dto->originalUrl;
            $model->shorten_url = $dto->shortenUrl;

            $model->save();
        }catch (\Exception $e){
            throw new \RuntimeException('Failed to save URL: ' . $e->getMessage());
        }
    }
}
