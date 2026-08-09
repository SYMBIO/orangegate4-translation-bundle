<?php

declare(strict_types=1);

namespace Symbio\OrangeGate\TranslationBundle\Admin;

use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Show\ShowMapper;
use Symbio\OrangeGate\AdminBundle\Admin\Admin as BaseAdmin;
use Symbio\OrangeGate\TranslationBundle\Entity\LanguageTranslation;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;

/**
 * @extends BaseAdmin<LanguageTranslation>
 */
class SystemLanguageTranslationAdmin extends BaseAdmin
{
    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('language', ChoiceType::class, [
                'label' => 'Jazyk',
                'expanded' => false,
                'choices' => [
                    'Čeština' => 'cs',
                    'English' => 'en',
                ],
            ])
            ->add('translation', TextType::class, ['label' => 'Překlad']);
    }

    protected function configureDatagridFilters(DatagridMapper $datagrid): void
    {
        $datagrid->add('language');
    }

    protected function configureExportFields(): array
    {
        return [
            'language',
            'translation',
        ];
    }

    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->addIdentifier('language')
            ->addIdentifier('translation')
            ->add(ListMapper::NAME_ACTIONS, null, [
                'actions' => [
                    'edit' => [],
                    'delete' => [],
                ],
            ]);
    }

    protected function configureShowFields(ShowMapper $show): void
    {
        $show
            ->add('id')
            ->add('language', null, ['label' => 'Language'])
            ->add('translation', null, ['label' => 'Translation']);
    }
}
