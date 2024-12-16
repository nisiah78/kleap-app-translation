<?php

namespace App\Services\Translation;

use App\Entity\Translation\KleapAppTranslation;
use App\Model\LanguageModel;
use App\Repository\KleapAppTranslationRepository;
use App\Services\Google\GoogleTranslationService;

class AppTranslationService
{
    public function __construct(
        private readonly GoogleTranslationService $googleTranslationService,
        private readonly KleapAppTranslationRepository $kptRepos,
    ) {
    }

    /**
     * @throws \JsonException
     */
    public function translateTextToAllLanguage(
        string $context,
        string $languageCodeOrg,
        string $key,
        string $q,
    ): void {
        foreach (LanguageModel::LANGUAGE_LIST_MATCH as $lang) {
            if (strtolower($lang) !== strtolower($languageCodeOrg)) {
                $txt = $this->googleTranslationService->translateText($q, $languageCodeOrg, $lang);
            } else {
                $txt = $q;
            }
            $this->createOrUpdateTranslation($context, $lang, $key, $txt);
        }
    }

    /**
     * @throws \JsonException
     */
    public function translateTextsToAllLanguage(
        KleapAppTranslation $translation
    ): void {
        foreach (LanguageModel::LANGUAGE_LIST_MATCH as $lang) {
            if (strtolower($lang) !== strtolower($translation->getLanguage())) {
                foreach ($translation->getTranslation() as $key => $q) {
                    $txt = $this->googleTranslationService->translateText($q, $translation->getLanguage(), $lang);
                    $this->createOrUpdateTranslation($translation->getContext(), $lang, $key, $txt);
                }
            } else {
                $this->mergeTranslation($translation);
            }
        }
    }

    public function createOrUpdateTranslation(
        string $context,
        string $lang,
        string $k,
        ?string $q = null
    ): KleapAppTranslation {
        $ctxTranslation = $this->kptRepos->findOneBy(['context' => $context, 'language' => $lang]);

        if (!$q) {
            // if q is empty do not display empty message, but the k
            $q = $k;
        }

        if ($ctxTranslation instanceof KleapAppTranslation) {
            $dataTr = $ctxTranslation->getTranslation();
            $dataTr[$k] = $q;
            $ctxTranslation->setTranslation($dataTr);
        } else {
            $ctxTranslation = new KleapAppTranslation();
            $ctxTranslation->setContext($context);
            $dataTr[$k] = $q;
            $ctxTranslation->setLanguage($lang);
            $ctxTranslation->setTranslation($dataTr);
        }

        $this->kptRepos->save($ctxTranslation);
        return $ctxTranslation;
    }

    public function mergeTranslation(
        KleapAppTranslation $kleapAppTranslation
    ): KleapAppTranslation {
        $ctxTranslation = $this->kptRepos->findOneBy(['context' => $kleapAppTranslation->getContext(), 'language' => $kleapAppTranslation->getLanguage()]);

        if ($ctxTranslation instanceof KleapAppTranslation) {
            $dataTr = $ctxTranslation->getTranslation();
            $dataTr = array_merge($kleapAppTranslation->getTranslation(), $dataTr);
            $ctxTranslation->setTranslation($dataTr);
        } else {
            $ctxTranslation = $kleapAppTranslation;
        }

        $this->kptRepos->save($ctxTranslation);
        return $ctxTranslation;
    }
}
