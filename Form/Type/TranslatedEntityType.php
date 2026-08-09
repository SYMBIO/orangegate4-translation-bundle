<?php

declare(strict_types=1);

namespace Symbio\OrangeGate\TranslationBundle\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EntityType;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TranslatedEntityType extends AbstractType
{
    public function __construct(
        private readonly RequestStack $requestStack,
    ) {
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'translation_path' => 'translations',
            'translation_property' => null,
            'property' => function (Options $options): string {
                $request = $this->requestStack->getCurrentRequest();
                if (null === $request) {
                    throw new \RuntimeException('Error while getting request');
                }

                return $options['translation_path'].'['.$request->getLocale().'].'.$options['translation_property'];
            },
        ]);
    }

    public function getParent(): string
    {
        return EntityType::class;
    }

    public function getBlockPrefix(): string
    {
        return 'orangegate_translatedEntity';
    }
}
