<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/midtrans.php';
require_once __DIR__ . '/OrderController.php';

function ensurePaymentSchema(): void
{
    initSchema();
    $connection = getConnection();

    $connection->query("CREATE TABLE IF NOT EXISTS payments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL UNIQUE,
        transaction_id VARCHAR(100) DEFAULT NULL,
        payment_method VARCHAR(50) DEFAULT NULL,
        amount DECIMAL(12,2) NOT NULL DEFAULT 0,
        payment_status VARCHAR(30) NOT NULL DEFAULT 'pending',
        proof_file VARCHAR(255) DEFAULT NULL,
        payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (order_id) REFERENCES orders(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $result = $connection->query("SHOW COLUMNS FROM payments LIKE 'proof_file'");
    if (!$result || $result->num_rows === 0) {
        $connection->query("ALTER TABLE payments ADD COLUMN proof_file VARCHAR(255) DEFAULT NULL");
    }

    $connection->close();
}

function savePaymentProofFile(array $file): array
{
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => true, 'path' => null, 'message' => ''];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'path' => null, 'message' => 'Gagal mengunggah bukti pembayaran.'];
    }

    $allowedExt = ['jpg', 'jpeg', 'png', 'pdf'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($fileExt, $allowedExt, true)) {
        return ['success' => false, 'path' => null, 'message' => 'Format file tidak didukung. Gunakan JPG, PNG, atau PDF.'];
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'path' => null, 'message' => 'Ukuran file maksimal 5 MB.'];
    }

    $uploadDir = __DIR__ . '/../images/payments';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $fileName = uniqid('pay_', true) . '.' . $fileExt;
    $filePath = $uploadDir . '/' . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $filePath)) {
        return ['success' => false, 'path' => null, 'message' => 'Gagal menyimpan bukti pembayaran.'];
    }

    return ['success' => true, 'path' => 'images/payments/' . $fileName, 'message' => ''];
}

function isMidtransConfigured(): bool
{
    $config = midtransConfig();
    return $config['server_key'] !== '' && $config['client_key'] !== '';
}

function normalizePaymentStatus(string $status): string
{
    $status = strtolower(trim($status));

    if (in_array($status, ['settlement', 'capture'], true)) {
        return 'settlement';
    }

    if (in_array($status, ['pending', 'challenge'], true)) {
        return 'pending';
    }

    if (in_array($status, ['failed', 'deny', 'cancel', 'expire', 'failure'], true)) {
        return 'failed';
    }

    return 'pending';
}

function getOrderIdFromTransactionOrderId(string $orderId): ?int
{
    if (preg_match('/ORDER-(\d+)-/', $orderId, $matches)) {
        return (int) $matches[1];
    }

    return null;
}

function getUnpaidUserOrders(int $userId): array
{
    ensurePaymentSchema();
    $connection = getConnection();
    $stmt = $connection->prepare("SELECT o.id, p.name AS package_name, o.weight, o.total_price, o.status, o.created_at, pay.payment_status, pay.proof_file
        FROM orders o
        JOIN packages p ON p.id = o.package_id
        LEFT JOIN payments pay ON pay.order_id = o.id
        WHERE o.user_id = ? AND (pay.id IS NULL OR pay.payment_status <> 'settlement')
        ORDER BY o.created_at DESC");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $orders = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
    $connection->close();

    return $orders;
}

function getPaymentHistory(int $userId): array
{
    ensurePaymentSchema();
    $connection = getConnection();
    $stmt = $connection->prepare("SELECT pay.id, pay.transaction_id, pay.payment_method, pay.amount, pay.payment_status, pay.payment_date, pay.proof_file, o.id AS order_id, p.name AS package_name
        FROM payments pay
        JOIN orders o ON o.id = pay.order_id
        JOIN packages p ON p.id = o.package_id
        WHERE o.user_id = ?
        ORDER BY pay.payment_date DESC");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $history = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
    $connection->close();

    return $history;
}

function upsertPaymentRecord(int $orderId, string $transactionId, string $paymentMethod, float $amount, string $status, ?string $proofFile = null): void
{
    ensurePaymentSchema();
    $connection = getConnection();
    $stmt = $connection->prepare("INSERT INTO payments (order_id, transaction_id, payment_method, amount, payment_status, proof_file)
        VALUES (?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE transaction_id = VALUES(transaction_id), payment_method = VALUES(payment_method), amount = VALUES(amount), payment_status = VALUES(payment_status), proof_file = VALUES(proof_file), payment_date = CURRENT_TIMESTAMP");
    $stmt->bind_param('issdss', $orderId, $transactionId, $paymentMethod, $amount, $status, $proofFile);
    $stmt->execute();
    $stmt->close();
    $connection->close();
}

function updatePaymentStatus(int $paymentId, string $status): bool
{
    ensurePaymentSchema();
    $status = normalizePaymentStatus($status);
    $connection = getConnection();

    $stmt = $connection->prepare('SELECT order_id, payment_status FROM payments WHERE id = ?');
    $stmt->bind_param('i', $paymentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    if (!$order) {
        $connection->close();
        return false;
    }

    $currentStatus = strtolower(trim((string) $order['payment_status']));
    $orderId = (int) $order['order_id'];

    if ($status === 'settlement' && $currentStatus !== 'pending') {
        $connection->close();
        return false;
    }

    if ($status === 'failed' && $currentStatus === 'failed') {
        $connection->close();
        return false;
    }

    $stmt = $connection->prepare('UPDATE payments SET payment_status = ?, payment_date = CURRENT_TIMESTAMP WHERE id = ?');
    $stmt->bind_param('si', $status, $paymentId);
    $updated = $stmt->execute();
    $stmt->close();

    if ($updated && $status === 'settlement') {
        $newOrderStatus = 'selesai';
        $stmt = $connection->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $stmt->bind_param('si', $newOrderStatus, $orderId);
        $stmt->execute();
        $stmt->close();
    }

    $connection->close();
    return (bool) $updated;
}

function createPaymentPayload(array $order, array $customer): array
{
    $config = midtransConfig();
    $orderId = 'ORDER-' . $order['id'] . '-' . time();

    return [
        'transaction_details' => [
            'order_id' => $orderId,
            'gross_amount' => (int) round((float) $order['total_price'])
        ],
        'customer_details' => [
            'first_name' => $customer['name'],
            'email' => $customer['email'],
            'phone' => $customer['phone'] ?? ''
        ],
        'item_details' => [[
            'id' => 'LAUNDRY-' . $order['id'],
            'price' => (int) round((float) $order['total_price']),
            'quantity' => 1,
            'name' => $order['package_name'] . ' #' . $order['id']
        ]],
        'callbacks' => [
            'finish' => $config['notification_url']
        ]
    ];
}

function requestMidtransToken(array $payload): array
{
    $config = midtransConfig();
    if ($config['server_key'] === '' || $config['client_key'] === '') {
        return [
            'success' => true,
            'message' => 'Midtrans belum dikonfigurasi, memakai mode demo.',
            'token' => 'demo-token-' . time(),
            'redirect_url' => null,
            'demo' => true,
        ];
    }

    $encoded = base64_encode($config['server_key'] . ':');
    $headers = [
        'Accept: application/json',
        'Content-Type: application/json',
        'Authorization: Basic ' . $encoded,
    ];

    $ch = curl_init($config['snap_url']);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_SLASHES),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($response === false || $error) {
        return [
            'success' => false,
            'message' => 'Gagal menghubungi Midtrans: ' . $error,
            'token' => null,
            'redirect_url' => null,
            'demo' => false,
        ];
    }

    $data = json_decode($response, true);
    if ($httpCode >= 200 && $httpCode < 300 && isset($data['token'])) {
        return [
            'success' => true,
            'message' => 'Token pembayaran berhasil dibuat.',
            'token' => $data['token'],
            'redirect_url' => $data['redirect_url'] ?? null,
            'demo' => false,
            'raw' => $data,
        ];
    }

    return [
        'success' => false,
        'message' => $data['status_message'] ?? 'Midtrans mengembalikan respons tidak valid.',
        'token' => null,
        'redirect_url' => null,
        'demo' => false,
        'raw' => $data,
    ];
}

function updatePaymentStatusFromNotification(array $payload): array
{
    $config = midtransConfig();
    $signature = $payload['signature_key'] ?? '';

    if ($config['server_key'] !== '' && $signature === '') {
        return [
            'success' => false,
            'message' => 'Signature not provided.',
        ];
    }

    if ($config['server_key'] !== '' && !verifyMidtransSignature($payload, $signature)) {
        return [
            'success' => false,
            'message' => 'Invalid signature.',
        ];
    }

    $orderId = getOrderIdFromTransactionOrderId((string) ($payload['order_id'] ?? ''));
    if ($orderId === null) {
        return [
            'success' => false,
            'message' => 'Order id was not found in the notification payload.',
        ];
    }

    $transactionId = (string) ($payload['transaction_id'] ?? $payload['id'] ?? 'NOTIFY-' . time());
    $paymentMethod = (string) ($payload['payment_type'] ?? $payload['payment_method'] ?? 'notification');
    $amount = (float) ($payload['gross_amount'] ?? 0);
    $status = normalizePaymentStatus((string) ($payload['transaction_status'] ?? 'pending'));

    upsertPaymentRecord($orderId, $transactionId, $paymentMethod, $amount, $status);

    return [
        'success' => true,
        'message' => 'Payment notification processed.',
        'order_id' => $orderId,
        'status' => $status,
    ];
}

function verifyMidtransSignature(array $payload, string $signatureKey): bool
{
    $config = midtransConfig();
    $serverKey = $config['server_key'];
    if ($serverKey === '') {
        return true;
    }

    $expected = hash('sha512', $payload['order_id'] . $payload['status_code'] . $payload['gross_amount'] . $serverKey);
    return hash_equals($expected, $signatureKey);
}
