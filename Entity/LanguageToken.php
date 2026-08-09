<?php

declare(strict_types=1);

namespace Symbio\OrangeGate\TranslationBundle\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symbio\OrangeGate\PageBundle\Entity\Site;

#[ORM\Entity(repositoryClass: LanguageTokenRepository::class)]
#[ORM\Table(name: 'language_token')]
class LanguageToken
{
    #[ORM\Id]
    #[ORM\Column(name: 'id', type: Types::INTEGER)]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private ?int $id = null;

    #[ORM\Column(name: 'token', type: Types::STRING, length: 255, unique: true)]
    private ?string $token = null;

    #[ORM\ManyToOne(targetEntity: Site::class, cascade: ['persist'])]
    #[ORM\JoinColumn(name: 'site_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    protected ?Site $site = null;

    /** @var Collection<int, LanguageTranslation> */
    #[ORM\OneToMany(targetEntity: LanguageTranslation::class, mappedBy: 'languageToken', fetch: 'EAGER', cascade: ['persist'])]
    private Collection $translations;

    public function __construct()
    {
        $this->translations = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setToken(?string $token): self
    {
        $this->token = $token;

        return $this;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function addTranslation(LanguageTranslation $translation): self
    {
        $this->translations[] = $translation;

        return $this;
    }

    public function removeTranslation(LanguageTranslation $translation): void
    {
        $this->translations->removeElement($translation);
    }

    /** @return Collection<int, LanguageTranslation> */
    public function getTranslations(): Collection
    {
        return $this->translations;
    }

    public function getExportTranslations(): string
    {
        $results = [];

        foreach ($this->translations as $trans) {
            $results[] = $trans->getTranslation();
        }

        return implode(',', $results);
    }

    public function __toString(): string
    {
        return (string) $this->token;
    }

    public function getSite(): ?Site
    {
        return $this->site;
    }

    public function setSite(?Site $site): self
    {
        $this->site = $site;

        return $this;
    }
}
