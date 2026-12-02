<?php

declare(strict_types=1);

namespace Waaz\SyliusDeferredOrderEmailPlugin\DependencyInjection\Compiler;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

final class RemoveOrderCompleteListenerPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        if ($container->hasDefinition('sylius.listener.order_complete')) {
            $container->removeDefinition('sylius.listener.order_complete');
        }

        if ($container->hasDefinition('sylius_shop.listener.order_complete')) {
            $container->removeDefinition('sylius_shop.listener.order_complete');
        }

        if ($container->hasAlias('sylius_shop.listener.order_complete')) {
            $container->removeAlias('sylius_shop.listener.order_complete');
        }
    }
}
