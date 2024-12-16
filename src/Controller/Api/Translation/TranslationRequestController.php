<?php

namespace App\Controller\Api\Translation;

use App\Entity\Translation\KleapAppTranslation;
use App\Model\LanguageModel;
use App\Repository\KleapAppTranslationRepository;
use BackblazeB2\Exceptions\NotFoundException;
use Doctrine\ORM\ORMException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpKernel\Attribute\AsController;

#[AsController]
class TranslationRequestController extends AbstractController
{
    public function __construct(
        private readonly KleapAppTranslationRepository $kptRepository,
    ) {
    }

    /**
     * @throws NotFoundException
     * @throws ORMException
     */
    public function __invoke(string $lang, string $namespace): KleapAppTranslation
    {
        if (strtolower($lang) === LanguageModel::DEFAULT_LANGUAGE) {
            $lang = LanguageModel::getLanguage(1);
        }
        $kleapTranslations = $this->kptRepository->findBy(['language' => $lang]);

        $translation = new KleapAppTranslation();
        $translation->setLanguage($lang);
        $translation->setContext($namespace);

        /**
         * @var KleapAppTranslation $kleapTranslation
         */
        foreach ($kleapTranslations as $kleapTranslation) {
            $translationData = array_merge($kleapTranslation->getTranslation(), $translation->getTranslation());

            $translation->setTranslation($translationData);
        }

        return $translation;
    }
}
