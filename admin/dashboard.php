<?php 
require __DIR__ . "/../includes/header.php";
// require __DIR__ . "/../includes/sidebar.php";
require __DIR__ . "/../includes/db.php";

// Total Orders
$totalOrders = $conn->query("SELECT COUNT(*) as total FROM orders")
                     ->fetch_assoc()['total'];

// Pending Orders
$pendingOrders = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status='pending'")
                       ->fetch_assoc()['total'];

// Completed Orders
$completedOrders = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status='completed'")
                         ->fetch_assoc()['total'];

// Revenue
$revenue = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE status='completed'")
                ->fetch_assoc()['total'];

$revenue = $revenue ?? 0;
?>

<h2 class="mb-4">Dashboard</h2>

<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Total Orders</h6>
            <h3><?= $totalOrders ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Pending Orders</h6>
            <h3><?= $pendingOrders ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Completed Orders</h6>
            <h3><?= $completedOrders ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Total Revenue</h6>
            <h3>₦<?= number_format($revenue,2) ?></h3>
        </div>
    </div>

</div>
<?php
$chartQuery = $conn->query("
    SELECT DATE(created_at) as date, COUNT(*) as total
    FROM orders
    GROUP BY DATE(created_at)
");

$dates = [];
$counts = [];

while($row = $chartQuery->fetch_assoc()){
    $dates[] = $row['date'];
    $counts[] = $row['total'];
}
?>

<div class="card p-4 shadow-sm mb-4">
    <h5>Orders Per Day</h5>
    <canvas id="ordersChart"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('ordersChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($dates) ?>,
        datasets: [{
            label: 'Orders',
            data: <?= json_encode($counts) ?>,
            borderWidth: 2,
            fill: true
        }]
    }
});
</script>