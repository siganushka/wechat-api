<?php

declare(strict_types=1);

namespace Siganushka\ApiFactory\Wechat\Miniapp;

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
class SessionKey extends AbstractRequest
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
            ->define('code')
            ->required()
            ->allowedTypes('string')
        ;
    }

    /**
     * @see https://developers.weixin.qq.com/miniprogram/dev/api-backend/open-api/login/auth.code2Session.html
     */
    protected function configureRequest(RequestOptions $request, array $options): void
    {
        $query = [
            'appid' => $options['appid'],
            'secret' => $options['secret'],
            'grant_type' => 'authorization_code',
            'js_code' => $options['code'],
        ];

        $request
            ->setUrl('https://api.weixin.qq.com/sns/jscode2session')
            ->setQuery($query)
        ;
    }

    protected function sendRequest(RequestOptions $request): ResponseInterface
    {
        $callback = function (ItemInterface $item) use ($request): ResponseInterface {
            $response = parent::sendRequest($request);
            $parsedResponse = $this->parseResponse($response);

            $item->expiresAfter(300);

            return StaticResponse::createFromArray($parsedResponse);
        };

        return $this->cache->get($request->__toString(), $callback);
    }
}
