<?php

declare(strict_types=1);

namespace Siganushka\ApiFactory\Wechat\Draft;

use Siganushka\ApiFactory\AbstractRequest;
use Siganushka\ApiFactory\RequestOptions;
use Siganushka\ApiFactory\Wechat\OptionSet;
use Siganushka\ApiFactory\Wechat\ParseResponseTrait;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Contracts\HttpClient\ResponseInterface;

/**
 * @extends AbstractRequest<array>
 */
class Publish extends AbstractRequest
{
    use ParseResponseTrait;

    protected function configureOptions(OptionsResolver $resolver): void
    {
        OptionSet::token($resolver);

        $resolver
            ->define('media_id')
            ->required()
            ->allowedTypes('string')
        ;
    }

    /**
     * @see https://developers.weixin.qq.com/doc/service/api/public/api_freepublish_submit.html
     */
    protected function configureRequest(RequestOptions $request, array $options): void
    {
        $query = [
            'access_token' => $options['token'],
        ];

        $body = [
            'media_id' => $options['media_id'],
        ];

        $request
            ->setMethod('POST')
            ->setUrl('https://api.weixin.qq.com/cgi-bin/freepublish/submit')
            ->setQuery($query)
            ->setJson($body)
        ;
    }

    protected function parseResponse(ResponseInterface $response): array
    {
        return $this->responseAsArray($response);
    }
}
