<?php

declare(strict_types=1);

namespace Waaz\SyliusDeferredOrderEmailPlugin\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

final class WaazSyliusDeferredOrderEmailExtension extends Extension implements PrependExtensionInterface
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $loader = new YamlFileLoader($container, new FileLocator(__DIR__ . '/../Resources/config'));
        $loader->load('services.yaml');
    }

    public function prepend(ContainerBuilder $container): void
    {
        if (!$container->hasExtension('winzou_state_machine')) {
            return;
        }

        $container->prependExtensionConfig('winzou_state_machine', [
            'sylius_order_payment' => [
                'callbacks' => [
                    'after' => [
                        'waaz_deferred_order_payment_confirmation_email' => [
                            'to' => ['paid'],
                            'do' => ['@sylius.mailer.order_email_manager.shop', 'sendConfirmationEmail'],
                            'args' => ['object'],
                        ],
                    ],
                ],
            ],
        ]);
    }
}
