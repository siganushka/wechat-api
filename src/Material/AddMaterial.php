<?php

declare(strict_types=1);

namespace Siganushka\ApiFactory\Wechat\Material;

use Siganushka\ApiFactory\AbstractRequest;
use Siganushka\ApiFactory\RequestOptions;
use Siganushka\ApiFactory\Wechat\OptionSet;
use Siganushka\ApiFactory\Wechat\ParseResponseTrait;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Contracts\HttpClient\ResponseInterface;

/**
 * @extends AbstractRequest<array{ media_id: string, url: string }>
 */
class AddMaterial extends AbstractRequest
{
    use ParseResponseTrait;

    protected function configureOptions(OptionsResolver $resolver): void
    {
        OptionSet::token($resolver);

        $resolver
            ->define('type')
            ->default('image')
            ->allowedValues('image', 'voice', 'video', 'thumb')
        ;

        $resolver
            ->define('media')
            ->required()
            ->allowedTypes('string', \SplFileInfo::class)
        ;
    }

    /**
     * @see https://developers.weixin.qq.com/doc/service/api/material/permanent/api_addmaterial.html
     */
    protected function configureRequest(RequestOptions $request, array $options): void
    {
        $query = [
            'access_token' => $options['token'],
            'type' => $options['type'],
        ];

        $body = [
            'media' => @fopen($options['media'], 'r'),
        ];

        $request
            ->setMethod('POST')
            ->setUrl('https://api.weixin.qq.com/cgi-bin/material/add_material')
            ->setQuery($query)
            ->setBody($body)
        ;
    }

    protected function parseResponse(ResponseInterface $response): array
    {
        /** @var array{ media_id: string, url: string } */
        $array = $this->responseAsArray($response);

        return $array;
    }
}
