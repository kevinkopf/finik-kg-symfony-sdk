<?php

namespace KevinKopf\FinikKgPaymentBundle;

use KevinKopf\FinikKgPaymentBundle\Command\GenerateKeysCommand;
use KevinKopf\FinikKgPaymentBundle\Payment\PaymentManager;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

class FinikKgPaymentBundle extends AbstractBundle
{
    public function configure(DefinitionConfigurator $definition): void
    {
        $definition
            ->rootNode()
            ->addDefaultsIfNotSet()
            ->children()
                ->scalarNode('public_key')
                    ->info('The key used to sign tokens (useless for HMAC). If not set, the key will be automatically computed from the secret key.')
                    ->defaultNull()
                ->end()
                ->scalarNode('secret_key')
                    ->info('The key used to sign tokens. It can be a raw secret (for HMAC), a raw RSA/ECDSA key or the path to a file itself being plaintext or PEM.')
                    ->defaultNull()
                ->end()
                ->scalarNode('pass_phrase')
                    ->info('The key passphrase (useless for HMAC)')
                    ->defaultNull()
                ->end()
                ->scalarNode('api_key')
                    ->info('API key for Finik.kg payment service')
                    ->defaultNull()
                ->end()
                ->scalarNode('base_url')
                    ->info('Finik.kg payment service base URL. Use the prod or the dev url that Finik.kg provides.')
                    ->defaultNull()
                ->end()
                ->scalarNode('redirect_url')
                    ->info('The URL to redirect to after a payment.')
                    ->defaultNull()
                ->end()
                ->scalarNode('account_id')
                    ->info('Account ID provided by Finik.kg.')
                    ->defaultNull()
                ->end()
                ->scalarNode('merchant_code')
                    ->info('Merchant category code provided by Finik.kg.')
                    ->defaultNull()
                ->end()
            ->end();
    }

    public function loadExtension(
        array                 $config,
        ContainerConfigurator $container,
        ContainerBuilder      $builder
    ): void
    {
        $container->import(__DIR__ . '/Resources/console.xml');
        $container
            ->services()
            ->get('finik_kg_payment.generate_keys_command')
            ->class(GenerateKeysCommand::class)
            ->arg(1, $config['secret_key'])
            ->arg(2, $config['public_key'])
            ->arg(3, $config['pass_phrase'])
        ;
        $container
            ->services()
            ->get('finik_kg_payment.payment_manager')
            ->class(PaymentManager::class)
            ->arg(0, $config['base_url'])
            ->arg(1, $config['redirect_url'])
            ->arg(2, $config['api_key'])
            ->arg(3, $config['secret_key'])
            ->arg(4, $config['pass_phrase'])
            ->arg(5, $config['account_id'])
            ->arg(6, $config['merchant_code'])
        ;
    }
}
