<?php
require_once __DIR__ . '/../../controllers/PaymentController.php';

$payload = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$orderId = (int) ($payload['order_id'] ?? 0);
$transactionStatus = $payload['transaction_status'] ?? 'pending';
$paymentType = $payload['payment_type'] ?? 'unknown';
$transactionId = $payload['transaction_id'] ?? ($payload['order_id'] ?? ('TX-' . time()));
$grossAmount = (float) ($payload['gross_amount'] ?? 0);
$signatureKey = $payload['signature_key'] ?? '';

if ($orderId > 0 && verifyMidtransSignature($payload, $signatureKey)) {
    $mappedStatus = in_array($transactionStatus, ['settlement', 'capture'], true) ? 'settlement' : $transactionStatus;
    upsertPaymentRecord($orderId, (string) $transactionId, (string) $paymentType, $grossAmount, $mappedStatus);

    $connection = getConnection();
    $stmt = $connection->prepare('UPDATE orders SET status = ? WHERE id = ?');
    $statusForOrder = $mappedStatus === 'settlement' ? 'selesai' : 'diproses';
    $stmt->bind_param('si', $statusForOrder, $orderId);
    $stmt->execute();
    $stmt->close();
    $connection->close();
}

http_response_code(200);
echo 'OK';
