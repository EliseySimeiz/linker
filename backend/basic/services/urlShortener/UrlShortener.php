<?php

namespace app\services\urlShortener;


class UrlShortener
{
    public const TEMPLATE_ITEM = '{short}';
    public const DEFAULT_TEMPLATE = 'http://localhost:8080/s/{short}';

    public function __construct(
        private int $length = 6
    )
    {}

    public static function render(string $short, string $template = self::DEFAULT_TEMPLATE): string
    {
        return str_replace(
            self::TEMPLATE_ITEM,
            $short,
            $template
        );
    }

    public function getShort(string $url): string
    {
        return substr(
            md5($url . time()),
            0,
            $this->length
        );
    }
}
