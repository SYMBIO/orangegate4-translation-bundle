<?php

declare(strict_types=1);

namespace Symbio\OrangeGate\TranslationBundle\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LanguageTranslationRepository::class)]
#[ORM\Table(name: 'language_translation')]
class LanguageTranslation
{
    #[ORM\Id]
    #[ORM\Column(name: 'id', type: Types::INTEGER)]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private ?int $id = null;

    #[ORM\Column(name: 'catalogue', type: Types::STRING, length: 255)]
    private string $catalogue = 'messages';

    #[ORM\Column(name: 'translation', type: Types::TEXT, nullable: true)]
    private ?string $translation = null;

    #[ORM\Column(name: 'language', type: Types::STRING, length: 20)]
    private ?string $language = null;

    #[ORM\ManyToOne(targetEntity: LanguageToken::class, inversedBy: 'translations', fetch: 'EAGER')]
    #[ORM\JoinColumn(name: 'language_token_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private ?LanguageToken $languageToken = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setCatalogue(string $catalogue): self
    {
        $this->catalogue = $catalogue;

        return $this;
    }

    public function getCatalogue(): string
    {
        return $this->catalogue;
    }

    public function setTranslation(?string $translation): self
    {
        $this->translation = $translation;

        return $this;
    }

    public function getTranslation(): ?string
    {
        return $this->translation;
    }

    public function setLanguage(?string $language): self
    {
        $this->language = $language;

        return $this;
    }

    public function getLanguage(): ?string
    {
        return $this->language;
    }

    public function setLanguageToken(?LanguageToken $languageToken): self
    {
        $this->languageToken = $languageToken;

        return $this;
    }

    public function getLanguageToken(): ?LanguageToken
    {
        return $this->languageToken;
    }

    public function __toString(): string
    {
        return $this->language.' - '.$this->translation;
    }
}
