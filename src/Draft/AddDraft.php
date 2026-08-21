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
class AddDraft extends AbstractRequest
{
    use ParseResponseTrait;

    protected function configureOptions(OptionsResolver $resolver): void
    {
        OptionSet::token($resolver);

        $resolver
            ->define('articles')
            ->allowedTypes(DraftNews::class.'[]')
        ;
    }

    /**
     * @see https://developers.weixin.qq.com/doc/service/api/draftbox/draftmanage/api_draft_add.html
     */
    protected function configureRequest(RequestOptions $request, array $options): void
    {
        $query = [
            'access_token' => $options['token'],
        ];

        $body = json_encode([
            'articles' => array_map(static fn (DraftNews $item) => $item->toArray(), $options['articles']),
        ], \JSON_UNESCAPED_UNICODE | \JSON_THROW_ON_ERROR);

        $request
            ->setMethod('POST')
            ->setUrl('https://api.weixin.qq.com/cgi-bin/draft/add')
            ->setQuery($query)
            ->setBody($body)
        ;
    }

    protected function parseResponse(ResponseInterface $response): array
    {
        return $this->responseAsArray($response);
    }
}
