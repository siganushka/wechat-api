<?php

declare(strict_types=1);

namespace Siganushka\ApiFactory\Wechat\Core;

use Siganushka\ApiFactory\ResolverExtensionInterface;
use Siganushka\ApiFactory\Wechat\Configuration;
use Siganushka\ApiFactory\Wechat\Jsapi\ConfigUtils;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class TicketExtension implements ResolverExtensionInterface
{
    public function __construct(
        protected readonly Configuration $configuration,
        protected readonly ?HttpClientInterface $httpClient = null,
        protected readonly ?CacheInterface $cache = null)
    {
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver
            ->define('type')
            ->default('jsapi')
            ->allowedValues('jsapi', 'wx_card')
        ;

        $resolver->setDefault('ticket', function (Options $options): string {
            $request = new Ticket($this->httpClient, $this->cache);
            $request->extend(new TokenExtension($this->configuration, $this->httpClient, $this->cache));

            $result = $request->send([
                'type' => $options['type'],
            ]);

            return $result['ticket'];
        });
    }

    public static function getExtendedClasses(): iterable
    {
        return [
            ConfigUtils::class,
        ];
    }
}
