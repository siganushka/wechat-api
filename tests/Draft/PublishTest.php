<?php

declare(strict_types=1);

namespace Siganushka\ApiFactory\Wechat\Tests\Draft;

use PHPUnit\Framework\TestCase;
use Siganushka\ApiFactory\Exception\ParseResponseException;
use Siganushka\ApiFactory\Wechat\Draft\Publish;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use Symfony\Component\OptionsResolver\Exception\MissingOptionsException;

class PublishTest extends TestCase
{
    protected Publish $request;

    protected function setUp(): void
    {
        $this->request = new Publish();
    }

    public function testResolve(): void
    {
        static::assertEquals([
            'token' => 'foo',
            'media_id' => 'bar',
        ], $this->request->resolve([
            'token' => 'foo',
            'media_id' => 'bar',
        ]));
    }

    public function testBuild(): void
    {
        $requestOptions = $this->request->build(['token' => 'foo', 'media_id' => 'bar']);

        static::assertSame('POST', $requestOptions->getMethod());
        static::assertSame('https://api.weixin.qq.com/cgi-bin/freepublish/submit', $requestOptions->getUrl());
        static::assertEquals([
            'query' => [
                'access_token' => 'foo',
            ],
            'json' => [
                'media_id' => 'bar',
            ],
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

        $result = (new Publish($client))->send(['token' => 'foo', 'media_id' => 'bar']);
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

        (new Publish($client))->send(['token' => 'foo', 'media_id' => 'bar']);
    }

    public function testTokenMissingOptionsException(): void
    {
        $this->expectException(MissingOptionsException::class);
        $this->expectExceptionMessage('The required option "token" is missing');

        $this->request->build(['media_id' => 'bar']);
    }

    public function testTokenInvalidOptionsException(): void
    {
        $this->expectException(InvalidOptionsException::class);
        $this->expectExceptionMessage('The option "token" with value 123 is expected to be of type "string", but is of type "int"');

        $this->request->build(['token' => 123, 'media_id' => 'bar']);
    }

    public function testMediaIdInvalidException(): void
    {
        $this->expectException(InvalidOptionsException::class);
        $this->expectExceptionMessage('The option "media_id" with value 123 is expected to be of type "string", but is of type "int"');

        $this->request->build(['token' => 'foo', 'media_id' => 123]);
    }
}
