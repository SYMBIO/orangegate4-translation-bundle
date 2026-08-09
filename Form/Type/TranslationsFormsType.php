<?php

declare(strict_types=1);

namespace Symbio\OrangeGate\TranslationBundle\Form\Type;

use Symbio\OrangeGate\TranslationBundle\Form\EventListener\TranslationsFormsListener;
use Symbio\OrangeGate\TranslationBundle\TranslationForm\TranslationForm;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TranslationsFormsType extends AbstractType
{
    public function __construct(
        private readonly TranslationForm $translationForm,
        private readonly TranslationsFormsListener $translationsListener,
        private readonly array $locales,
        private readonly string $defaultLocale,
        private readonly array $requiredLocales = [],
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->addEventSubscriber($this->translationsListener);

        $formsOptions = $this->translationForm->getFormsOptions($options);
        foreach ($options['locales'] as $locale) {
            if (isset($formsOptions[$locale])) {
                $builder->add(
                    $locale,
                    $options['form_type'],
                    $formsOptions[$locale] + ['required' => \in_array($locale, $options['required_locales'], true)]
                );
            }
        }
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $view->vars['default_locale'] = $this->defaultLocale;
        $view->vars['required_locales'] = $options['required_locales'];
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'by_reference' => false,
            'locales' => $this->locales,
            'required_locales' => $this->requiredLocales,
            'form_type' => null,
            'form_options' => [],
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'orangegate_translationsForms';
    }
}
