<?php

namespace app\services\urlShortener\interfaces;

interface UrlCheckerInterface
{
    public function check(string $url): bool;
}
