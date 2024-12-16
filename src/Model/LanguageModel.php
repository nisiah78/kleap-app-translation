<?php

namespace App\Model;

final class LanguageModel
{
    public const LANGUAGE_LIST = [
        1 => 'en',
        2 => 'fr',
        3 => 'pt',
        4 => 'es',
        5 => 'de',
    ];
    public const LANGUAGE_LIST_MATCH = [
        'En' => 'en',
        'Fr' => 'fr',
        'Pt' => 'pt',
        'Es' => 'es',
        'De' => 'de',
    ];

    public const DEFAULT_LANGUAGE = 'default';

    public static function getLanguageList(): array
    {
        return [
            self::LANGUAGE_LIST[1],
            self::LANGUAGE_LIST[2],
            self::LANGUAGE_LIST[3],
            self::LANGUAGE_LIST[4],
            self::LANGUAGE_LIST[5],
        ];
    }


    public static function getLanguageId(?array $languages): int
    {

        $intersectLang = array_intersect($languages ?? [], self::LANGUAGE_LIST);

        if (empty($intersectLang)) {
            return 1;
        }

        return array_search($intersectLang[0], self::LANGUAGE_LIST, true);
    }


    public static function getLanguageById(string $language): int|string|null
    {
        return array_search($language, self::LANGUAGE_LIST);
    }

    public static function getLanguage(?int $id): string
    {
        if ($id === null || $id === 0) {
            return self::LANGUAGE_LIST[1];
        }

        return self::LANGUAGE_LIST[$id];
    }
}
