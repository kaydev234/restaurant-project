<?php 
require "../includes/header.php";
require "../includes/sidebar.php";
require "../includes/db.php";

$id = $_GET['id'];

$order = $conn->query("
    SELECT orders.*, users.name as customer
    FROM orders 
    JOIN users ON orders.user_id = users.id
    WHERE orders.id = $id
")->fetch_assoc();

$items = $conn->query("
    SELECT order_items.*, products.name 
    FROM order_items
    JOIN products ON order_items.product_id = products.id
    WHERE order_items.order_id = $id
");
?>

<h2>Order #<?= $order['id'] ?></h2>

<p><strong>Customer:</strong> <?= $order['customer'] ?></p>
<p><strong>Status:</strong> <?= $order['status'] ?></p>

<form method="POST" action="update_status.php">
    <input type="hidden" name="id" value="<?= $order['id'] ?>">
    <select name="status" class="form-select w-25 mb-3">
        <option value="pending">Pending</option>
        <option value="confirmed">Confirmed</option>
        <option value="preparing">Preparing</option>
        <option value="completed">Completed</option>
        <option value="cancelled">Cancelled</option>
    </select>
    <button class="btn btn-primary">Update Status</button>
</form>

<hr>

<h5>Items</h5>
<table class="table">
<?php while($item = $items->fetch_assoc()): ?>
<tr>
    <td><?= $item['name'] ?></td>
    <td><?= $item['quantity'] ?></td>
    <td>₦<?= number_format($item['price'],2) ?></td>
</tr>
<?php endwhile; ?>
</table>

<?php require "../includes/footer.php"; ?>