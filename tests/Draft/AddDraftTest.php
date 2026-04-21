<?php

declare(strict_types=1);

namespace Siganushka\ApiFactory\Wechat\Tests\Draft;

use PHPUnit\Framework\TestCase;
use Siganushka\ApiFactory\Exception\ParseResponseException;
use Siganushka\ApiFactory\Wechat\Draft\AddDraft;
use Siganushka\ApiFactory\Wechat\Draft\DraftNews;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use Symfony\Component\OptionsResolver\Exception\MissingOptionsException;

class AddDraftTest extends TestCase
{
    protected AddDraft $request;

    protected function setUp(): void
    {
        $this->request = new AddDraft();
    }

    public function testResolve(): void
    {
        $draftNews = [
            new DraftNews('foo', 'bar', 'baz'),
        ];

        static::assertEquals([
            'token' => 'foo',
            'articles' => $draftNews,
        ], $this->request->resolve([
            'token' => 'foo',
            'articles' => $draftNews,
        ]));
    }

    public function testBuild(): void
    {
        $draftNews = [
            new DraftNews('foo', 'bar', 'baz'),
        ];

        $body = json_encode([
            'articles' => array_map(static fn (DraftNews $item) => $item->toArray(), $draftNews),
        ], \JSON_UNESCAPED_UNICODE | \JSON_THROW_ON_ERROR);

        $requestOptions = $this->request->build(['token' => 'foo', 'articles' => $draftNews]);

        static::assertSame('POST', $requestOptions->getMethod());
        static::assertSame('https://api.weixin.qq.com/cgi-bin/draft/add', $requestOptions->getUrl());
        static::assertEquals([
            'query' => [
                'access_token' => 'foo',
            ],
            'body' => $body,
        ], $requestOptions->toArray());
    }

    public function testSend(): void
    {
        $data = [
            'foo' => 'bar',
        ];

        $body = json_encode($data, \JSON_THROW_ON_ERROR);

        $mockResponse = new MockResponse($body);
        $client = new MockHttpClient($mockResponse);

        $draftNews = [
            new DraftNews('foo', 'bar', 'baz'),
        ];

        $result = (new AddDraft($client))->send(['token' => 'foo', 'articles' => $draftNews]);
        static::assertSame($data, $result);
    }

    public function testSendWithParseResponseException(): void
    {
        $this->expectException(ParseResponseException::class);
        $this->expectExceptionCode(16);
        $this->expectExceptionMessage('test error');

        $data = [
            'foo' => 'bar',
        ];

        $data = [
            'errcode' => 16,
            'errmsg' => 'test error',
        ];

        $body = json_encode($data, \JSON_THROW_ON_ERROR);

        $mockResponse = new MockResponse($body);
        $client = new MockHttpClient($mockResponse);

        $draftNews = [
            new DraftNews('foo', 'bar', 'baz'),
        ];

        (new AddDraft($client))->send(['token' => 'foo', 'articles' => $draftNews]);
    }

    public function testTokenMissingOptionsException(): void
    {
        $this->expectException(MissingOptionsException::class);
        $this->expectExceptionMessage('The required option "token" is missing');

        $draftNews = [
            new DraftNews('foo', 'bar', 'baz'),
        ];

        $this->request->build(['articles' => $draftNews]);
    }

    public function testTokenInvalidOptionsException(): void
    {
        $this->expectException(InvalidOptionsException::class);
        $this->expectExceptionMessage('The option "token" with value 123 is expected to be of type "string", but is of type "int"');

        $draftNews = [
            new DraftNews('foo', 'bar', 'baz'),
        ];

        $this->request->build(['token' => 123, 'articles' => $draftNews]);
    }

    public function testArticlesInvalidException(): void
    {
        $this->expectException(InvalidOptionsException::class);
        $this->expectExceptionMessage(\sprintf('The option "articles" with value "bar" is expected to be of type "%s", but is of type "string"', DraftNews::class.'[]'));

        $this->request->build(['token' => 'foo', 'articles' => 'bar']);
    }
}
