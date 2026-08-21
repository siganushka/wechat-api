<?php

declare(strict_types=1);

namespace Siganushka\ApiFactory\Wechat\Affiaccount;

use Siganushka\ApiFactory\AbstractRequest;
use Siganushka\ApiFactory\RequestOptions;
use Siganushka\ApiFactory\Wechat\OptionSet;
use Siganushka\ApiFactory\Wechat\ParseResponseTrait;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Contracts\HttpClient\ResponseInterface;

/**
 * @extends AbstractRequest<array>
 */
class User extends AbstractRequest
{
    use ParseResponseTrait;

    protected function configureOptions(OptionsResolver $resolver): void
    {
        OptionSet::token($resolver);

        $resolver
            ->define('next_openid')
            ->default(null)
            ->allowedTypes('null', 'string')
        ;
    }

    /**
     * @see https://developers.weixin.qq.com/doc/service/api/usermanage/userinfo/api_getfans.html
     */
    protected function configureRequest(RequestOptions $request, array $options): void
    {
        $query = array_filter([
            'access_token' => $options['token'],
            'next_openid' => $options['next_openid'],
        ], static fn ($value) => null !== $value);

        $request
            ->setUrl('https://api.weixin.qq.com/cgi-bin/user/get')
            ->setQuery($query)
        ;
    }

    protected function parseResponse(ResponseInterface $response): array
    {
        return $this->responseAsArray($response)['data']['openid'] ?? [];
    }
}
