<?php

declare(strict_types=1);

namespace Waaz\SyliusDeferredOrderEmailPlugin;

use Sylius\Bundle\CoreBundle\Application\SyliusPluginTrait;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\Bundle;
use Waaz\SyliusDeferredOrderEmailPlugin\DependencyInjection\Compiler\RemoveOrderCompleteListenerPass;

final class WaazSyliusDeferredOrderEmailPlugin extends Bundle
{
    use SyliusPluginTrait;

    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        $container->addCompilerPass(new RemoveOrderCompleteListenerPass());
    }

    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
