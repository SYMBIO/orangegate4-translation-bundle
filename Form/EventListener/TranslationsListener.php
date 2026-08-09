<?php

declare(strict_types=1);

namespace Symbio\OrangeGate\TranslationBundle\Form\EventListener;

use Symbio\OrangeGate\TranslationBundle\Form\Type\TranslationsFieldsType;
use Symbio\OrangeGate\TranslationBundle\TranslationForm\TranslationForm;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;

class TranslationsListener implements EventSubscriberInterface
{
    public function __construct(
        private readonly TranslationForm $translationForm,
    ) {
    }

    public function preSetData(FormEvent $event): void
    {
        $form = $event->getForm();

        $translatableClass = $form->getParent()?->getConfig()->getDataClass();
        if (null === $translatableClass) {
            return;
        }

        $translationClass = $this->getTranslationClass($translatableClass);

        $formOptions = $form->getConfig()->getOptions();
        $fieldsOptions = $this->translationForm->getFieldsOptions($translationClass, $formOptions);

        foreach ($formOptions['locales'] as $locale) {
            if (isset($fieldsOptions[$locale])) {
                $form->add($locale, TranslationsFieldsType::class, [
                    'data_class' => $translationClass,
                    'fields' => $fieldsOptions[$locale],
                    'required' => \in_array($locale, $formOptions['required_locales'], true),
                ]);
            }
        }
    }

    public function submit(FormEvent $event): void
    {
        $data = $event->getData();

        foreach ($data as $locale => $translation) {
            if (!$translation) {
                $data->removeElement($translation);
            } else {
                $translation->setLanguage($locale);
            }
        }
    }

    public static function getSubscribedEvents(): array
    {
        return [
            FormEvents::PRE_SET_DATA => 'preSetData',
            FormEvents::SUBMIT => 'submit',
        ];
    }

    private function getTranslationClass(string $translatableClass): string
    {
        if (method_exists($translatableClass, 'getTranslationEntityClass')) {
            return $translatableClass::getTranslationEntityClass();
        }

        if (method_exists($translatableClass, 'getTranslationClass')) {
            return $translatableClass::getTranslationClass();
        }

        return $translatableClass.'Translation';
    }
}
