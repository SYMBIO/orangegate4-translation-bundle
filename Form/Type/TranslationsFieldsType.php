<?php

declare(strict_types=1);

namespace Symbio\OrangeGate\TranslationBundle\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TranslationsFieldsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        foreach ($options['fields'] as $fieldName => $fieldConfig) {
            if ($fieldConfig instanceof FormBuilderInterface) {
                $builder->add($fieldConfig);
            } else {
                $fieldType = $fieldConfig['field_type'];
                unset($fieldConfig['field_type']);

                $builder->add($fieldName, $fieldType, $fieldConfig);
            }
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'fields' => [],
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'orangegate_translationsFields';
    }
}
