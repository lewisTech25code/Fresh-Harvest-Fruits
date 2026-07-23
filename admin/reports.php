<?php
require_once "../includes/db.php";

if (!is_logged_in() || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$conn = db_connect();

/* ===========================
   Dashboard Statistics
=========================== */

$totalProducts = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM products")
)['total'];

$totalCustomers = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='customer'")
)['total'];

$totalOrders = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders")
)['total'];

$totalRevenue = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT IFNULL(SUM(total),0) AS revenue FROM orders")
)['revenue'];

$pendingOrders = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE status='Pending'")
)['total'];

$deliveredOrders = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE status='Delivered'")
)['total'];

/* ===========================
   Recent Orders
=========================== */

$recentOrders = mysqli_query($conn,"
SELECT
o.order_number,
u.fullname,
o.total,
o.status,
o.created_at
FROM orders o
LEFT JOIN users u
ON o.user_id=u.id
ORDER BY o.created_at DESC
LIMIT 10
");

/* ===========================
   Best Selling Products
=========================== */

$bestProducts = mysqli_query($conn,"
SELECT
p.product_name,
SUM(oi.quantity) AS sold
FROM order_items oi
LEFT JOIN products p
ON oi.product_id=p.id
GROUP BY oi.product_id
ORDER BY sold DESC
LIMIT 5
");

include "../includes/header.php";
include "../includes/navbar.php";
?>

<main>

<section class="container">

<div class="section-title">

<span>Admin</span>

<h2>Business Reports</h2>

</div>

<div class="admin-grid">

<div class="admin-card">
<h3>Total Revenue</h3>
<h2>Ksh <?php echo number_format($totalRevenue,2); ?></h2>
</div>

<div class="admin-card">
<h3>Total Orders</h3>
<h2><?php echo $totalOrders; ?></h2>
</div>

<div class="admin-card">
<h3>Customers</h3>
<h2><?php echo $totalCustomers; ?></h2>
</div>

<div class="admin-card">
<h3>Products</h3>
<h2><?php echo $totalProducts; ?></h2>
</div>

<div class="admin-card">
<h3>Pending Orders</h3>
<h2><?php echo $pendingOrders; ?></h2>
</div>

<div class="admin-card">
<h3>Delivered Orders</h3>
<h2><?php echo $deliveredOrders; ?></h2>
</div>

</div>

<br>

<div class="card card-vertical">

<h3>Recent Orders</h3>

<table class="admin-table">

<thead>

<tr>

<th>Order</th>

<th>Customer</th>

<th>Total</th>

<th>Status</th>

<th>Date</th>

</tr>

</thead>

<tbody>

<?php if(mysqli_num_rows($recentOrders)>0): ?>

<?php while($row=mysqli_fetch_assoc($recentOrders)): ?>

<tr>

<td><?php echo escape($row['order_number']); ?></td>

<td><?php echo escape($row['fullname']); ?></td>

<td>Ksh <?php echo number_format($row['total'],2); ?></td>

<td><?php echo escape($row['status']); ?></td>

<td><?php echo date("d M Y",strtotime($row['created_at'])); ?></td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="5" style="text-align:center;">
No orders found.
</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

<br>

<div class="card card-vertical">

<h3>Best Selling Products</h3>

<table class="admin-table">

<thead>

<tr>

<th>Product</th>

<th>Units Sold</th>

</tr>

</thead>

<tbody>

<?php if(mysqli_num_rows($bestProducts)>0): ?>

<?php while($row=mysqli_fetch_assoc($bestProducts)): ?>

<tr>

<td><?php echo escape($row['product_name']); ?></td>

<td><?php echo $row['sold']; ?></td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="2" style="text-align:center;">
No sales yet.
</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</section>

</main>

<?php include "../includes/footer.php"; ?>