<?php
declare(strict_types=1);

$dsn = getenv('TEST_DB_DSN') ?: 'mysql:host=127.0.0.1;dbname=restaurant_test;charset=utf8mb4';
$user = getenv('TEST_DB_USER') ?: 'root';
$pass = getenv('TEST_DB_PASS') ?: 'root';

$pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);

$required = ['users', 'orders', 'order_items', 'reservations', 'contact_messages'];
$tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
foreach ($required as $table) {
    if (!in_array($table, $tables, true)) {
        throw new RuntimeException("Missing required table: {$table}");
    }
}

$email = 'integration-' . bin2hex(random_bytes(5)) . '@example.test';
$passwordHash = password_hash('TestPassword123!', PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users(fullname,email,password,role) VALUES(?,?,?,?)');
$stmt->execute(['Integration Test', $email, $passwordHash, 'user']);
$userId = (int) $pdo->lastInsertId();

try {
    $check = $pdo->prepare('SELECT id, password, role FROM users WHERE email = ?');
    $check->execute([$email]);
    $createdUser = $check->fetch();
    if (!$createdUser || !password_verify('TestPassword123!', $createdUser['password']) || $createdUser['role'] !== 'user') {
        throw new RuntimeException('User registration/password verification test failed.');
    }

    $pdo->beginTransaction();
    $total = 15.00;
    $order = $pdo->prepare("INSERT INTO orders(user_id,total_amount,status) VALUES(?,?,'pending')");
    $order->execute([$userId, $total]);
    $orderId = (int) $pdo->lastInsertId();

    $item = $pdo->prepare('INSERT INTO order_items(order_id,item_name,unit_price,quantity,line_total) VALUES(?,?,?,?,?)');
    $item->execute([$orderId, 'Garlic Bread', 5.00, 3, 15.00]);
    $pdo->commit();

    $verify = $pdo->prepare('SELECT o.total_amount, o.status, COUNT(oi.id) AS item_count, SUM(oi.line_total) AS items_total FROM orders o JOIN order_items oi ON oi.order_id=o.id WHERE o.id=? GROUP BY o.id');
    $verify->execute([$orderId]);
    $savedOrder = $verify->fetch();
    if (!$savedOrder || (float)$savedOrder['total_amount'] !== 15.00 || $savedOrder['status'] !== 'pending' || (int)$savedOrder['item_count'] !== 1 || (float)$savedOrder['items_total'] !== 15.00) {
        throw new RuntimeException('Order and order-item transaction test failed.');
    }

    $reservation = $pdo->prepare('INSERT INTO reservations(full_name,email,phone,reservation_date,reservation_time,guests) VALUES(?,?,?,?,?,?)');
    $reservation->execute(['Integration Test', $email, '08000000000', '2030-01-01', '18:00:00', 2]);

    $message = $pdo->prepare('INSERT INTO contact_messages(name,email,message) VALUES(?,?,?)');
    $message->execute(['Integration Test', $email, 'Integration test message']);

    echo "PASS: required tables, user/password storage, order transaction, reservation insert, and contact-message insert.\n";
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $cleanup = $pdo->prepare('DELETE FROM users WHERE id = ?');
    $cleanup->execute([$userId]);
    $pdo->prepare('DELETE FROM reservations WHERE email = ?')->execute([$email]);
    $pdo->prepare('DELETE FROM contact_messages WHERE email = ?')->execute([$email]);
}
