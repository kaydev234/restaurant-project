<?php 
require '../../includes/header.php';
// require "../../includes/sidebar.php";
require "../../includes/db.php";

$result = $conn->query("
    SELECT orders.*, users.name as customer 
    FROM orders 
    JOIN users ON orders.user_id = users.id
    ORDER BY orders.created_at DESC
");
?>

<h2 class="mb-4">Orders</h2>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>

<?php while($order = $result->fetch_assoc()): ?>

<tr>
    <td><?= $order['id'] ?></td>
    <td><?= $order['customer'] ?></td>
    <td>₦<?= number_format($order['total_amount'],2) ?></td>
    <td>
        <?php
        $status = $order['status'];
        $badge = match($status){
            'pending' => 'warning',
            'confirmed' => 'primary',
            'preparing' => 'info',
            'completed' => 'success',
            'cancelled' => 'danger',
        };
        ?>
        <span class="badge bg-<?= $badge ?>">
            <?= ucfirst($status) ?>
        </span>
    </td>
    <td><?= $order['created_at'] ?></td>
    <td>
        <a href="view.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-dark">
            View
        </a>
    </td>
</tr>

<?php endwhile; ?>

    </tbody>
</table>

<?php require "../../includes/footer.php"; ?>