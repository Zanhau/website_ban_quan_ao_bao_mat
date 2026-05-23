<?php


require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/security.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data) || !isset($data['items']) || !is_array($data['items'])) {
    http_response_code(400);
    exit('Dữ liệu đơn hàng không hợp lệ.');
}

$items = [];
foreach ($data['items'] as $item) {
    $productId = (int)($item['product_id'] ?? 0);
    $quantity = (int)($item['quantity'] ?? 0);
    if ($productId <= 0 || $quantity <= 0 || $quantity > 99) {
        http_response_code(400);
        exit('Sản phẩm hoặc số lượng không hợp lệ.');
    }
    $items[] = ['product_id' => $productId, 'quantity' => $quantity];
}

if (count($items) === 0) {
    http_response_code(400);
    exit('Giỏ hàng trống.');
}

try {
    $pdo->beginTransaction();

    $totalAmount = 0;
    $orderItems = [];

    $productStmt = $pdo->prepare('SELECT id, price FROM products WHERE id = ? LIMIT 1');
    foreach ($items as $item) {
        $productStmt->execute([$item['product_id']]);
        $product = $productStmt->fetch();
        if (!$product) {
            throw new RuntimeException('Không tìm thấy sản phẩm.');
        }
        $unitPrice = (int)$product['price'];
        $lineTotal = $unitPrice * $item['quantity'];
        $totalAmount += $lineTotal;
        $orderItems[] = [
            'product_id' => $item['product_id'],
            'quantity' => $item['quantity'],
            'unit_price' => $unitPrice
        ];
    }

    $orderStmt = $pdo->prepare('INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, ?)');
    $orderStmt->execute([(int)$_SESSION['user_id'], $totalAmount, 'pending']);
    $orderId = (int)$pdo->lastInsertId();

    $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)');
    foreach ($orderItems as $orderItem) {
        $itemStmt->execute([$orderId, $orderItem['product_id'], $orderItem['quantity'], $orderItem['unit_price']]);
    }

    $pdo->commit();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => true, 'order_id' => $orderId, 'total_amount' => $totalAmount]);
} catch (Throwable $e) {
    $pdo->rollBack();
    http_response_code(500);
    exit('Không tạo được đơn hàng.');
}
