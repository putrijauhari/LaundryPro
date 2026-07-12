<?php

function loadDotEnv(string $envPath): void
{
    if (!is_file($envPath)) {
        return;
    }

    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        [$key, $value] = array_pad(explode('=', $line, 2), 2, '');
        $key = trim($key);
        $value = trim($value, " \t\n\r\0\x0B\"'");

        if ($key === '') {
            continue;
        }

        if (!getenv($key)) {
            putenv($key . '=' . $value);
        }

        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

loadDotEnv(__DIR__ . '/../.env');

function midtransConfig(): array
{
    $serverKey = getenv('MIDTRANS_SERVER_KEY') ?: $_ENV['MIDTRANS_SERVER_KEY'] ?? '';
    $clientKey = getenv('MIDTRANS_CLIENT_KEY') ?: $_ENV['MIDTRANS_CLIENT_KEY'] ?? '';
    $isProduction = filter_var(getenv('MIDTRANS_IS_PRODUCTION') ?: $_ENV['MIDTRANS_IS_PRODUCTION'] ?? false, FILTER_VALIDATE_BOOL);
    $snapUrl = getenv('MIDTRANS_SNAP_URL') ?: $_ENV['MIDTRANS_SNAP_URL'] ?? ($isProduction ? 'https://app.midtrans.com/snap/v1/transactions' : 'https://app.sandbox.midtrans.com/snap/v1/transactions');
    $notificationUrl = getenv('MIDTRANS_NOTIFICATION_URL') ?: $_ENV['MIDTRANS_NOTIFICATION_URL'] ?? 'http://127.0.0.1:8000/views/user/payment-notification.php';

    return [
        'server_key' => (string) $serverKey,
        'client_key' => (string) $clientKey,
        'is_production' => (bool) $isProduction,
        'snap_url' => (string) $snapUrl,
        'notification_url' => (string) $notificationUrl,
    ];
}
