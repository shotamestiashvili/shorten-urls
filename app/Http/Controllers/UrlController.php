<?php

namespace App\Http\Controllers;

use App\Actions\Url\CreateShortenAction;
use App\Data\CreateUrlData;
use App\Http\Requests\CreateUrlRequest;
use App\Interfaces\UrlRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class UrlController extends Controller
{
    public function create(CreateUrlRequest $request, CreateShortenAction $action): JsonResponse
    {
        $createUrlData = new CreateUrlData($request->get('original_url'));

        $shortenUrl = $action->execute($createUrlData);

        return response()->json(['shorten_url' => $shortenUrl]);
    }

    public function show(string $shorten, UrlRepositoryInterface $urlRepository): RedirectResponse|JsonResponse
    {
        $realUrl = $urlRepository->findOriginalUrlByShortenUrl($shorten);

        if (!$realUrl) {
            return response()->json(['message' => 'URL not found'], 404);
        }

       return response()->redirectTo($realUrl, '301');
    }
}
