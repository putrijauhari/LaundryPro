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

function getOrdersByUserSummary(): array
{
    initSchema();
    $connection = getConnection();

    $result = $connection->query("SELECT u.id, u.name, u.email, COUNT(o.id) AS total_orders, COALESCE(SUM(o.total_price),0) AS total_spent
        FROM users u
        JOIN orders o ON o.user_id = u.id
        WHERE u.role = 'user'
        GROUP BY u.id
        ORDER BY total_orders DESC, total_spent DESC, u.name ASC");

    $summary = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $connection->close();

    return $summary;
}

function getDailyOrderSummary(): array
{
    initSchema();
    $connection = getConnection();

    $result = $connection->query("SELECT DATE(created_at) AS order_date, COUNT(*) AS total_orders, COALESCE(SUM(total_price),0) AS total_revenue
        FROM orders
        GROUP BY DATE(created_at)
        ORDER BY order_date DESC");

    $summary = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $connection->close();

    return $summary;
}

function getOrderTotals(): array
{
    initSchema();
    $connection = getConnection();

    $result = $connection->query("SELECT COUNT(*) AS total_orders, COALESCE(SUM(total_price),0) AS total_revenue FROM orders");
    $totals = $result ? $result->fetch_assoc() : ['total_orders' => 0, 'total_revenue' => 0];

    $connection->close();

    return $totals;
}

function getMonthlyRevenueSummary(): array
{
    initSchema();
    $connection = getConnection();

    $result = $connection->query("SELECT DATE_FORMAT(created_at, '%Y-%m') AS period, COUNT(*) AS total_orders, COALESCE(SUM(total_price),0) AS revenue
        FROM orders
        GROUP BY DATE_FORMAT(created_at, '%Y-%m')
        ORDER BY period DESC LIMIT 6");

    $summary = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $connection->close();

    return $summary;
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
    $stmt = $connection->prepare("SELECT o.id, p.name AS package_name, o.weight, o.total_price, o.status, pay.payment_status, o.created_at
        FROM orders o
        JOIN packages p ON p.id=o.package_id
        LEFT JOIN payments pay ON pay.order_id = o.id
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

    $stmt = $connection->prepare("SELECT o.status, pay.payment_status FROM orders o LEFT JOIN payments pay ON pay.order_id = o.id WHERE o.user_id = ? ORDER BY o.created_at DESC LIMIT 1");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $latest = $stmt->get_result()->fetch_assoc();
    if ($latest) {
        if (!empty($latest['payment_status'])) {
            $summary['latest_status'] = $latest['payment_status'];
        } else {
            $summary['latest_status'] = $latest['status'];
        }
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

function updateOrderStatus(int $orderId, string $status): array
{
    initSchema();
    $allowedStatuses = ['menunggu', 'diterima', 'diproses', 'dicuci', 'disetrika', 'selesai'];
    $status = strtolower(trim($status));

    if (!in_array($status, $allowedStatuses, true)) {
        return ['success' => false, 'message' => 'Status tidak valid.'];
    }

    $connection = getConnection();
    $stmt = $connection->prepare('SELECT id FROM orders WHERE id = ?');
    $stmt->bind_param('i', $orderId);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$order) {
        $connection->close();
        return ['success' => false, 'message' => 'Pesanan tidak ditemukan.'];
    }

    $stmt = $connection->prepare('UPDATE orders SET status = ? WHERE id = ?');
    $stmt->bind_param('si', $status, $orderId);
    $stmt->execute();
    $stmt->close();
    $connection->close();

    return ['success' => true, 'message' => 'Status pesanan berhasil diperbarui.'];
}
