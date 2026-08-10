<?php

declare(strict_types=1);

namespace Symbio\OrangeGate\TranslationBundle\Controller;

use Sonata\AdminBundle\Controller\CRUDController;
use Symbio\OrangeGate\PageBundle\Entity\SitePool;
use Symbio\OrangeGate\TranslationBundle\Admin\LanguageTokenAdmin;
use Symfony\Component\Form\FormRendererInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Twig\Environment;

/**
 * @phpstan-extends CRUDController<object>
 */
class LanguageTokenAdminController extends CRUDController
{
    public static function getSubscribedServices(): array
    {
        // Keys are locator ids; FQCN values are type hints. Wire key→id via
        // container.service_subscriber tags in the app (dots are invalid as PHP types).
        return [
            'orangegate.site.pool' => SitePool::class,
            'twig' => Environment::class,
            'form.renderer' => FormRendererInterface::class,
        ] + parent::getSubscribedServices();
    }

    public function listAction(Request $request): Response
    {
        if (false === $this->admin->isGranted('LIST')) {
            throw new AccessDeniedException();
        }

        \assert($this->admin instanceof LanguageTokenAdmin);

        $pool = $this->container->get('orangegate.site.pool');
        \assert($pool instanceof SitePool);

        $sites = $pool->getSites();
        $currentSite = $pool->getCurrentSite($request);

        $datagrid = $this->admin->getDatagrid();
        $datagrid->setValue('site', null, $currentSite->getId());
        $formView = $datagrid->getForm()->createView();

        $formRenderer = $this->container->get('form.renderer');
        \assert($formRenderer instanceof FormRendererInterface);
        $formRenderer->setTheme($formView, $this->admin->getFilterTheme());

        return $this->render('@SymbioOrangeGateTranslation/LanguageTokenAdmin/list.html.twig', [
            'action' => 'list',
            'sites' => $sites,
            'datagrid' => $datagrid,
            'currentSite' => $currentSite,
            'form' => $formView,
            'csrf_token' => $this->getCsrfToken('sonata.batch'),
        ]);
    }
}
