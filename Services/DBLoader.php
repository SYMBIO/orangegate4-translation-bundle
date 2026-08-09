<?php

declare(strict_types=1);

namespace Symbio\OrangeGate\TranslationBundle\Services;

use Doctrine\ORM\EntityManagerInterface;
use Symbio\OrangeGate\TranslationBundle\Entity\LanguageTranslation;
use Symfony\Component\Config\Resource\FileResource;
use Symfony\Component\Translation\Loader\LoaderInterface;
use Symfony\Component\Translation\MessageCatalogue;

class DBLoader implements LoaderInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public function load(mixed $resource, string $locale, string $domain = 'messages'): MessageCatalogue
    {
        $catalogue = new MessageCatalogue($locale);

        try {
            $translations = $this->entityManager
                ->getRepository(LanguageTranslation::class)
                ->getTranslations($locale, $domain);
        } catch (\Throwable) {
            return $catalogue;
        }

        foreach ($translations as $translation) {
            $catalogue->set(
                $translation->getLanguageToken()->getToken(),
                $translation->getTranslation(),
                $domain
            );
        }

        if (\is_string($resource) && '' !== $resource) {
            $catalogue->addResource(new FileResource($resource));
        }

        return $catalogue;
    }
}
