<?php

namespace App\Entity\Translation;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use App\Controller\Api\Translation\TranslationRequestController;
use App\Repository\KleapAppTranslationRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: KleapAppTranslationRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['kleap:app-translation:read']],
    denormalizationContext: ['groups' => ['kleap:app-translation:write']],
    security: "is_granted('PUBLIC_ACCESS')",
)]
#[Get(
    uriTemplate: '/public/translations/{language}',
    uriVariables: [
        'language' => 'language',
    ],
    openapiContext: [
        'summary' => 'List translation for a given language',
        'description' => '',
    ],
    security: "is_granted('PUBLIC_ACCESS')",
)]
#[Get(
    uriTemplate: '/public/translations/{lang}/{namespace}',
    controller: TranslationRequestController::class,
    openapiContext: [
        'summary' => 'List translation for a given language',
        'description' => '',
    ],
    security: "is_granted('PUBLIC_ACCESS')",
    read: false,
)]
class KleapAppTranslation
{
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'json')]
    #[Groups([
        'kleap:app-translation:read',
    ])]
    private array $translation = [];

    #[ORM\Column(type: 'string')]
    #[Groups([
        'kleap:app-translation:read',
    ])]
    private string $context;

    #[ORM\Column(type: 'string')]
    #[Groups([
        'kleap:app-translation:read',
    ])]
    private string $language;

    private ?string $key = null;

    private ?string $value = null;

    public function getKey(): ?string
    {
        return $this->key;
    }

    public function setKey(string $key): static
    {
        $this->key = $key;
        return $this;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(string $value): static
    {
        $this->value = $value;
        return $this;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTranslation(): array
    {
        return $this->translation;
    }

    public function setTranslation(array $translation): static
    {
        $this->translation = $translation;

        return $this;
    }

    public function getLanguage(): string
    {
        return $this->language;
    }

    public function setLanguage(string $language): static
    {
        $this->language = $language;

        return $this;
    }

    public function setContext(string $context): static
    {
        $this->context = $context;

        return $this;
    }

    public function getContext(): string
    {
        return $this->context;
    }
}
