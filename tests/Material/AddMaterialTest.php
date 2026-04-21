<?php

declare(strict_types=1);

namespace Siganushka\ApiFactory\Wechat\Tests\Draft;

use PHPUnit\Framework\TestCase;
use Siganushka\ApiFactory\Exception\ParseResponseException;
use Siganushka\ApiFactory\Wechat\Material\AddMaterial;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use Symfony\Component\OptionsResolver\Exception\MissingOptionsException;

class AddMaterialTest extends TestCase
{
    protected AddMaterial $request;

    protected function setUp(): void
    {
        $this->request = new AddMaterial();
    }

    public function testResolve(): void
    {
        static::assertEquals([
            'token' => 'foo',
            'type' => 'image',
            'media' => './path/to/baz.png',
        ], $this->request->resolve([
            'token' => 'foo',
            'media' => './path/to/baz.png',
        ]));

        static::assertEquals([
            'token' => 'foo',
            'type' => 'voice',
            'media' => './path/to/baz.png',
        ], $this->request->resolve([
            'token' => 'foo',
            'type' => 'voice',
            'media' => './path/to/baz.png',
        ]));
    }

    public function testBuild(): void
    {
        $requestOptions = $this->request->build(['token' => 'foo', 'media' => './path/to/baz.png']);
        static::assertSame('POST', $requestOptions->getMethod());
        static::assertSame('https://api.weixin.qq.com/cgi-bin/material/add_material', $requestOptions->getUrl());
        static::assertEquals([
            'query' => [
                'access_token' => 'foo',
                'type' => 'image',
            ],
            'body' => [
                'media' => false,
            ],
        ], $requestOptions->toArray());

        $requestOptions = $this->request->build(['token' => 'foo', 'type' => 'video', 'media' => './path/to/baz.png']);
        static::assertEquals([
            'query' => [
                'access_token' => 'foo',
                'type' => 'video',
            ],
            'body' => [
                'media' => false,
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

        $result = (new AddMaterial($client))->send(['token' => 'foo', 'media' => './path/to/baz.png']);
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

        (new AddMaterial($client))->send(['token' => 'foo', 'media' => './path/to/baz.png']);
    }

    public function testTokenMissingOptionsException(): void
    {
        $this->expectException(MissingOptionsException::class);
        $this->expectExceptionMessage('The required option "token" is missing');

        $this->request->build(['media' => './path/to/baz.png']);
    }

    public function testTokenInvalidOptionsException(): void
    {
        $this->expectException(InvalidOptionsException::class);
        $this->expectExceptionMessage('The option "token" with value 123 is expected to be of type "string", but is of type "int"');

        $this->request->build(['token' => 123, 'media' => './path/to/baz.png']);
    }

    public function testMediaIdInvalidException(): void
    {
        $this->expectException(InvalidOptionsException::class);
        $this->expectExceptionMessage('The option "type" with value "bar" is invalid. Accepted values are: "image", "voice", "video", "thumb"');

        $this->request->build(['token' => 'foo', 'type' => 'bar', 'media' => './path/to/baz.png']);
    }
}
