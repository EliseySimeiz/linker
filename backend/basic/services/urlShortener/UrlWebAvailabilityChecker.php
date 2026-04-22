<?php

namespace app\services\urlShortener;


use app\services\urlShortener\interfaces\UrlCheckerInterface;

class UrlWebAvailabilityChecker implements UrlCheckerInterface
{
    private ?string $error = null;
    private int $timeout = 3;

    public function check(string $url): bool
    {
        $this->error = null;

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_NOBODY => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);

        if ($curlError) {
            $this->error = "Ошибка соединения: {$curlError}";
            return false;
        }

        if ($httpCode >= 200 && $httpCode < 400) {
            return true;
        }

        $this->error = "URL недоступен (HTTP код: {$httpCode})";
        return false;
    }

    public function getError(): ?string
    {
        return $this->error;
    }
}
