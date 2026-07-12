<?php
require_once __DIR__ . '/../../controllers/PaymentController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$payload = json_decode(file_get_contents('php://input'), true);
if (!is_array($payload)) {
    $payload = $_POST;
}

$result = updatePaymentStatusFromNotification($payload);

if ($result['success']) {
    $connection = getConnection();
    $stmt = $connection->prepare('UPDATE orders SET status = ? WHERE id = ?');
    $statusForOrder = $result['status'] === 'settlement' ? 'selesai' : 'diproses';
    $stmt->bind_param('si', $statusForOrder, $result['order_id']);
    $stmt->execute();
    $stmt->close();
    $connection->close();
}

http_response_code($result['success'] ? 200 : 400);
echo json_encode($result);
