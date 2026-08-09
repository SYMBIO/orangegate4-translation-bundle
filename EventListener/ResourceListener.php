<?php

declare(strict_types=1);

namespace Symbio\OrangeGate\TranslationBundle\EventListener;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Contracts\Translation\TranslatorInterface;

class ResourceListener
{
    public function __construct(
        private readonly TranslatorInterface $translator,
        private readonly RequestStack $requestStack,
    ) {
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $this->requestStack->getCurrentRequest();
        if (null === $request) {
            return;
        }

        $locale = $request->getLocale();

        $this->translator->addResource('db', '', $locale, 'messages');
        $this->translator->addResource('db', '', $locale, 'validators');
    }
}
