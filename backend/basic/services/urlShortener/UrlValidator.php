<?php

namespace app\services\urlShortener;

class UrlValidator
{
    private ?string $error = null;

    public function validate(string $url): bool
    {
        $this->error = null;

        if (empty(trim($url))) {
            $this->error = 'URL не может быть пустым';
            return false;
        }

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            $this->error = 'Неверный формат URL';
            return false;
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);
        if (!in_array($scheme, ['http', 'https'])) {
            $this->error = 'Поддерживаются только http и https протоколы';
            return false;
        }

        if (strlen($url) > 2048) {
            $this->error = 'URL слишком длинный (максимум 2048 символов)';
            return false;
        }

        return true;
    }

    public function getError(): ?string
    {
        return $this->error;
    }
}
