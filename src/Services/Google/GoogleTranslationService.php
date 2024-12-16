<?php

declare(strict_types=1);

namespace App\Services\Google;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class GoogleTranslationService
{
    public const GOOGLE_TRAD_API = 'https://translate.googleapis.com/translate_a/single';

    public function __construct(
        private readonly HttpClientInterface $client,
    ) {
    }

    public function translateText(string $text, string $languageCodeOriginal, string $languageCodeToTranslate): ?string
    {
        $client = 'gtx';
        $response = $this->client->request(
            'GET',
            sprintf(
                self::GOOGLE_TRAD_API . '?client=%s&sl=%s&tl=%s&dt=%s&q=%s',
                $client,
                strtolower($languageCodeOriginal),
                strtolower($languageCodeToTranslate),
                't',
                $text
            ),
            [
                'headers' => [
                    'Accept' => 'application/json',
                ],
            ]
        );

        $responseJson = $response->getContent();

        $data = json_decode($responseJson, true, 512, JSON_THROW_ON_ERROR);

        if (isset($data[0][0][1])) {
            return $data[0][0][0];
        }

        return null;
    }
}
