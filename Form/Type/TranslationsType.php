<?php

declare(strict_types=1);

namespace Symbio\OrangeGate\TranslationBundle\Form\Type;

use Doctrine\Common\Collections\ArrayCollection;
use Symbio\OrangeGate\TranslationBundle\Form\EventListener\TranslationsListener;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TranslationsType extends AbstractType
{
    public function __construct(
        private readonly TranslationsListener $translationsListener,
        private readonly array $locales,
        private readonly string $defaultLocale,
        private readonly array $requiredLocales = [],
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->addEventSubscriber($this->translationsListener);
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $view->vars['default_locale'] = $options['default_locale'];
        $view->vars['required_locales'] = $options['required_locales'];
        $view->vars['translation_domain'] = $options['translation_domain'];
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'by_reference' => false,
            'empty_data' => new ArrayCollection(),
            'locales' => $this->locales,
            'default_locale' => $this->defaultLocale,
            'required_locales' => $this->requiredLocales,
            'fields' => [],
            'exclude_fields' => [],
            'translation_domain' => '',
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'orangegate_translations';
    }
}
