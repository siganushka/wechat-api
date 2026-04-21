<?php

declare(strict_types=1);

namespace Siganushka\ApiFactory\Wechat\Draft;

class DraftNews
{
    protected array $data = [];

    public function __construct(string $title, string $content, string $thumbMediaId)
    {
        $this->data['title'] = $title;
        $this->data['content'] = $content;
        $this->data['thumb_media_id'] = $thumbMediaId;
    }

    public function toArray(): array
    {
        return $this->data;
    }
}
