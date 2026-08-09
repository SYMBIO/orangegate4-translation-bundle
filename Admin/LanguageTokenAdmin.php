<?php

declare(strict_types=1);

namespace Symbio\OrangeGate\TranslationBundle\Admin;

use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Form\Type\CollectionType;
use Sonata\AdminBundle\Show\ShowMapper;
use Sonata\PageBundle\Model\SiteInterface;
use Sonata\PageBundle\Model\SiteManagerInterface;
use Symbio\OrangeGate\AdminBundle\Admin\Admin as BaseAdmin;
use Symbio\OrangeGate\PageBundle\Entity\SitePool;
use Symbio\OrangeGate\TranslationBundle\Entity\LanguageToken;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\KernelInterface;

/**
 * @extends BaseAdmin<LanguageToken>
 */
class LanguageTokenAdmin extends BaseAdmin
{
    private ?SiteManagerInterface $siteManager = null;
    private ?SitePool $sitePool = null;
    private ?KernelInterface $kernel = null;

    protected function configureFormFields(FormMapper $form): void
    {
        $site = $this->getSite();
        if (!$site) {
            $form->add('token', TextType::class, ['label' => 'Key']);
        } else {
            $form->add('token', TextType::class, [
                'label' => 'Key',
                'data' => strtolower($site->getSlug()).'.',
            ]);
        }

        $form->add('translations', CollectionType::class, [
            'by_reference' => false,
        ], [
            'edit' => 'inline',
            'inline' => 'table',
            'sortable' => 'position',
            'admin_code' => 'orangegate.admin.translation',
        ]);
    }

    protected function configureDatagridFilters(DatagridMapper $datagrid): void
    {
        $datagrid
            ->add('token')
            ->add('site', null, [
                'show_filter' => false,
            ]);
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

        $site = $this->sitePool?->getCurrentSite($this->getRequest());

        foreach ($object->getTranslations() as $tr) {
            $tr->setLanguageToken($object);
        }

        if ($site) {
            $object->setSite($site);
        }
    }

    public function preUpdate(object $object): void
    {
        $this->clearTranslationCache();

        foreach ($object->getTranslations() as $tr) {
            $tr->setLanguageToken($object);
        }
    }

    protected function alterNewInstance(object $object): void
    {
        if ($site = $this->getSite()) {
            $object->setSite($site);
        }
    }

    public function getSite(): SiteInterface|false
    {
        if (!$this->hasRequest()) {
            return false;
        }

        $request = $this->getRequest();
        $siteId = null;

        if (Request::METHOD_POST === $request->getMethod()) {
            $values = $request->get($this->getUniqid());
            $siteId = $values['site'] ?? null;
        }

        $siteId = null !== $siteId ? $siteId : $request->get('siteId');

        if ($siteId) {
            $site = $this->siteManager?->findOneBy(['id' => $siteId]);

            if (!$site) {
                throw new \RuntimeException('Unable to find the site with id='.$request->get('siteId'));
            }

            return $site;
        }

        return false;
    }

    public function setSiteManager(SiteManagerInterface $siteManager): void
    {
        $this->siteManager = $siteManager;
    }

    public function setSitePool(SitePool $sitePool): void
    {
        $this->sitePool = $sitePool;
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
