<?php

declare(strict_types=1);

namespace Siganushka\ApiFactory\Wechat\Tests\Draft;

use PHPUnit\Framework\TestCase;
use Siganushka\ApiFactory\Wechat\Draft\DraftNews;

class DraftNewsTest extends TestCase
{
    public function testAll(): void
    {
        $draftNews = new DraftNews('foo', 'bar', 'baz');
        static::assertSame([
            'title' => 'foo',
            'content' => 'bar',
            'thumb_media_id' => 'baz',
        ], $draftNews->toArray());
    }
}
