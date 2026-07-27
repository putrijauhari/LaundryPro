<?php
require_once __DIR__ . '/../config/database.php';

function getDashboardStats(): array
{
    initSchema();
    $connection = getConnection();

    $stats = [
        'customers' => 0,
        'orders_today' => 0,
        'revenue' => 0,
        'active_orders' => 0,
    ];

    $stats['customers'] = (int) $connection->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetch_row()[0];
    $stats['orders_today'] = (int) $connection->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at)=CURDATE()")->fetch_row()[0];
    $stats['revenue'] = (float) $connection->query("SELECT COALESCE(SUM(total_price),0) FROM orders WHERE DATE(created_at)=CURDATE()")->fetch_row()[0];
    $stats['active_orders'] = (int) $connection->query("SELECT COUNT(*) FROM orders WHERE status IN ('menunggu','diproses','dicuci','disetrika')")->fetch_row()[0];

    $connection->close();

    return $stats;
}

function getRecentOrders(): array
{
    initSchema();
    $connection = getConnection();
    $result = $connection->query("SELECT o.id, u.name, p.name AS package_name, o.weight, o.total_price, o.status
        FROM orders o
        JOIN users u ON u.id=o.user_id
        JOIN packages p ON p.id=o.package_id
        ORDER BY o.created_at DESC LIMIT 5");

    $orders = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $connection->close();

    return $orders;
}

function getUserOrders(int $userId): array
{
    initSchema();
    $connection = getConnection();
    $stmt = $connection->prepare("SELECT o.id, p.name AS package_name, o.weight, o.total_price, o.status, o.created_at
        FROM orders o
        JOIN packages p ON p.id=o.package_id
        WHERE o.user_id = ?
        ORDER BY o.created_at DESC");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $orders = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
    $connection->close();

    return $orders;
}

function getUserSummary(int $userId): array
{
    initSchema();
    $connection = getConnection();

    $summary = [
        'total_orders' => 0,
        'active_orders' => 0,
        'pending_orders' => 0,
        'latest_status' => 'Belum ada pesanan',
    ];

    $stmt = $connection->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $summary['total_orders'] = (int) $stmt->get_result()->fetch_row()[0];
    $stmt->close();

    $stmt = $connection->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND status IN ('menunggu','diproses','dicuci','disetrika')");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $summary['active_orders'] = (int) $stmt->get_result()->fetch_row()[0];
    $stmt->close();

    $stmt = $connection->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND status = 'menunggu'");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $summary['pending_orders'] = (int) $stmt->get_result()->fetch_row()[0];
    $stmt->close();

    $stmt = $connection->prepare("SELECT status FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $latest = $stmt->get_result()->fetch_row();
    if ($latest) {
        $summary['latest_status'] = ucfirst($latest[0]);
    }
    $stmt->close();

    $connection->close();

    return $summary;
}

function confirmOrder(int $orderId): array
{
    initSchema();
    $connection = getConnection();
    
    $result = ['success' => false, 'message' => 'Pesanan tidak ditemukan'];
    
    $stmt = $connection->prepare("SELECT id, status FROM orders WHERE id = ?");
    $stmt->bind_param('i', $orderId);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    if ($order && $order['status'] === 'menunggu') {
        $newStatus = 'diterima';
        $stmt = $connection->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param('si', $newStatus, $orderId);
        $stmt->execute();
        $stmt->close();
        
        $result = ['success' => true, 'message' => 'Pesanan berhasil dikonfirmasi'];
    } elseif ($order) {
        $result = ['success' => false, 'message' => 'Pesanan tidak dalam status menunggu'];
    }
    
    $connection->close();
    
    return $result;
}
