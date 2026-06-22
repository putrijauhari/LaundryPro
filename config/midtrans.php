<?php

function midtransConfig(): array
{
    return [
        'server_key' => getenv('MIDTRANS_SERVER_KEY') ?: '',
        'client_key' => getenv('MIDTRANS_CLIENT_KEY') ?: '',
        'is_production' => filter_var(getenv('MIDTRANS_IS_PRODUCTION') ?: false, FILTER_VALIDATE_BOOL),
        'snap_url' => getenv('MIDTRANS_SNAP_URL') ?: 'https://app.sandbox.midtrans.com/snap/v1/transactions',
        'notification_url' => getenv('MIDTRANS_NOTIFICATION_URL') ?: 'http://127.0.0.1:8000/views/user/payment-notification.php',
    ];
}
