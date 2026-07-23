<?php
require_once __DIR__ . '/../includes/db.php';

// Only allow logged-in admins
if (!is_admin()) {
    header("Location: ../login.php");
    exit;
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';

$conn = db_connect();

// Dashboard statistics
$totalProducts = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM products"))[0];
$totalCustomers = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role='customer'"))[0];
$totalOrders = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM orders"))[0];
$totalRevenue = mysqli_fetch_row(mysqli_query($conn, "SELECT IFNULL(SUM(total),0) FROM orders WHERE status='Delivered'"))[0];
?>

<main>
<section class="container">

<div class="section-title">
    <span>Admin Dashboard</span>
    <h2>Fresh Harvest Management System</h2>
</div>

<div class="admin-grid">

<div class="admin-card">
<h3><?php echo $totalProducts; ?></h3>
<p>Total Products</p>
<a href="products.php" class="btn">Manage Products</a>
</div>

<div class="admin-card">
<h3><?php echo $totalOrders; ?></h3>
<p>Total Orders</p>
<a href="orders.php" class="btn">View Orders</a>
</div>

<div class="admin-card">
<h3><?php echo $totalCustomers; ?></h3>
<p>Customers</p>
<a href="customers.php" class="btn">Customers</a>
</div>

<div class="admin-card">
<h3>Ksh <?php echo number_format($totalRevenue,2); ?></h3>
<p>Revenue</p>
<a href="reports.php" class="btn">Reports</a>
</div>

</div>

</section>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>