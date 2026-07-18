<?php

namespace Config;

class Midtrans
{
    public string $serverKey  = 'SB-Mid-server-your_server_key_here';
    public string $clientKey  = 'SB-Mid-client-your_client_key_here';
    public bool $isProduction = false;
    public bool $isSanitized  = true;
    public bool $is3ds        = true;

    public function __construct()
    {
        $envFile = ROOTPATH . '.env';

        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (str_starts_with(trim($line), '#')) continue;
                if (str_contains($line, '=')) {
                    [$key, $value] = explode('=', $line, 2);
                    $key = trim($key);
                    $value = trim($value);
                    if ($key === 'midtrans.server_key') {
                        $this->serverKey = $value ?: $this->serverKey;
                    } elseif ($key === 'midtrans.client_key') {
                        $this->clientKey = $value ?: $this->clientKey;
                    } elseif ($key === 'midtrans.is_production') {
                        $this->isProduction = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                    }
                }
            }
        }
    }
}
