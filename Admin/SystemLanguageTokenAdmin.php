<?php

declare(strict_types=1);

namespace Symbio\OrangeGate\TranslationBundle\Admin;

use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Form\Type\CollectionType;
use Sonata\AdminBundle\Show\ShowMapper;
use Symbio\OrangeGate\AdminBundle\Admin\Admin as BaseAdmin;
use Symbio\OrangeGate\TranslationBundle\Entity\LanguageToken;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpKernel\KernelInterface;

/**
 * @extends BaseAdmin<LanguageToken>
 */
class SystemLanguageTokenAdmin extends BaseAdmin
{
    protected $baseRouteName = 'admin_orangegate_translation_systemlanguagetoken';
    protected $baseRoutePattern = 'translation/system-languagetoken';

    private ?KernelInterface $kernel = null;

    protected function configureFormFields(FormMapper $form): void
    {
        $site = $this->getRequest()->get('siteId');

        if (!$site) {
            $form->add('token', TextType::class, ['label' => 'Key']);
        } else {
            $form->add('token', TextType::class, [
                'label' => 'Key',
                'data' => $site.'.',
            ]);
        }

        $form->add('translations', CollectionType::class, [
            'by_reference' => false,
        ], [
            'edit' => 'inline',
            'inline' => 'table',
            'sortable' => 'position',
            'admin_code' => 'orangegate.admin.system_translation',
        ]);
    }

    protected function configureDatagridFilters(DatagridMapper $datagrid): void
    {
        $datagrid->add('token');
    }

    protected function configureExportFields(): array
    {
        $results = $this->getModelManager()->getExportFields($this->getClass());
        $results[] = 'export_translations';

        return $results;
    }

    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->addIdentifier('token')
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
            ->add('token', null, ['label' => 'Key']);
    }

    public function prePersist(object $object): void
    {
        $this->clearTranslationCache();

        foreach ($object->getTranslations() as $tr) {
            $tr->setLanguageToken($object);
        }
    }

    public function preUpdate(object $object): void
    {
        $this->clearTranslationCache();

        foreach ($object->getTranslations() as $tr) {
            $tr->setLanguageToken($object);
        }
    }

    protected function configureQuery(\Sonata\AdminBundle\Datagrid\ProxyQueryInterface $query): \Sonata\AdminBundle\Datagrid\ProxyQueryInterface
    {
        $query->andWhere($query->expr()->isNull($query->getRootAlias().'.site'));

        return $query;
    }

    public function setKernel(KernelInterface $kernel): void
    {
        $this->kernel = $kernel;
    }

    private function clearTranslationCache(): void
    {
        if (null === $this->kernel) {
            return;
        }

        $cacheDir = $this->kernel->getCacheDir();
        $finder = new Finder();
        $finder->in([$cacheDir.'/../../*/translations'])->files();

        foreach ($finder as $file) {
            unlink($file->getRealPath());
        }

        if (is_dir($cacheDir.'/translations')) {
            rmdir($cacheDir.'/translations');
        }
    }
}
