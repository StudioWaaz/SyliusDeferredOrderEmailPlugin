<?php

declare(strict_types=1);

namespace Waaz\SyliusDeferredOrderEmailPlugin\EventListener;

use Sylius\Bundle\CoreBundle\Mailer\OrderEmailManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Workflow\Event\CompletedEvent;

#[AsEventListener(event: 'workflow.sylius_order_payment.completed.pay')]
final class SendOrderConfirmationEmailListener
{
    public function __construct(
        #[Autowire(service: 'sylius_shop.mailer.order_email_manager')]
        private readonly OrderEmailManagerInterface $orderEmailManager,
    ) {
    }

    public function __invoke(CompletedEvent $event): void
    {
        $this->orderEmailManager->sendConfirmationEmail($event->getSubject());
    }
}
