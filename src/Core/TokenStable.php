<?php

declare(strict_types=1);

namespace Siganushka\ApiFactory\Wechat\Core;

use Siganushka\ApiFactory\AbstractRequest;
use Siganushka\ApiFactory\RequestOptions;
use Siganushka\ApiFactory\Response\StaticResponse;
use Siganushka\ApiFactory\Wechat\OptionSet;
use Siganushka\ApiFactory\Wechat\ParseResponseTrait;
use Symfony\Component\Cache\Adapter\NullAdapter;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

/**
 * @extends AbstractRequest<array>
 */
class TokenStable extends AbstractRequest
{
    use ParseResponseTrait { responseAsArray as parseResponse; }

    private readonly CacheInterface $cache;

    public function __construct(?HttpClientInterface $httpClient = null, ?CacheInterface $cache = null)
    {
        $this->cache = $cache ?? new NullAdapter();

        parent::__construct($httpClient);
    }

    protected function configureOptions(OptionsResolver $resolver): void
    {
        OptionSet::appid($resolver);
        OptionSet::secret($resolver);

        $resolver
            ->define('grant_type')
            ->default('client_credential')
            ->allowedTypes('string')
        ;

        $resolver
            ->define('force_refresh')
            ->default(false)
            ->allowedTypes('bool')
        ;
    }

    /**
     * @see https://developers.weixin.qq.com/doc/service/api/base/api_getstableaccesstoken.html
     */
    protected function configureRequest(RequestOptions $request, array $options): void
    {
        $json = [
            'appid' => $options['appid'],
            'secret' => $options['secret'],
            'grant_type' => $options['grant_type'],
            'force_refresh' => $options['force_refresh'],
        ];

        $request
            ->setMethod('POST')
            ->setUrl('https://api.weixin.qq.com/cgi-bin/stable_token')
            ->setJson($json)
        ;
    }

    protected function sendRequest(RequestOptions $request): ResponseInterface
    {
        $callback = function (ItemInterface $item) use ($request): ResponseInterface {
            $response = parent::sendRequest($request);
            $parsedResponse = $this->parseResponse($response);

            $item->expiresAfter($parsedResponse['expires_in'] ?? 7200);

            return StaticResponse::createFromArray($parsedResponse);
        };

        return $this->cache->get($request->__toString(), $callback);
    }
}
