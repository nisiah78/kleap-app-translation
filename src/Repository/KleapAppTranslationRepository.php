<?php

namespace App\Repository;

use App\Entity\Kleap\Workspace\Workspace;
use App\Entity\Media;
use App\Entity\Translation\KleapAppTranslation;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

class KleapAppTranslationRepository extends BaseRepository
{
    public function getEntityClass(): string
    {
        return KleapAppTranslation::class;
    }
}
