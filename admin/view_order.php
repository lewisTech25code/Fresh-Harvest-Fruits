<?php
require_once "../includes/db.php";

if (!is_logged_in()) {
    header("Location: ../login.php");
    exit;
}

$conn = db_connect();

if (!isset($_GET['id'])) {
    die("Order not found.");
}

$order_id = (int)$_GET['id'];

// Get Order
$stmt = mysqli_prepare($conn,"
SELECT
o.*,
u.fullname,
u.email
FROM orders o
LEFT JOIN users u
ON o.user_id=u.id
WHERE o.id=?
");

mysqli_stmt_bind_param($stmt,"i",$order_id);
mysqli_stmt_execute($stmt);

$order=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if(!$order){
    die("Order not found.");
}

// Get Products
$stmt=mysqli_prepare($conn,"
SELECT
oi.quantity,
oi.price,
p.product_name,
p.image
FROM order_items oi
LEFT JOIN products p
ON oi.product_id=p.id
WHERE oi.order_id=?
");

mysqli_stmt_bind_param($stmt,"i",$order_id);
mysqli_stmt_execute($stmt);

$items=mysqli_stmt_get_result($stmt);

include "../includes/header.php";
?>

<div class="container mt-5">

<a href="orders.php" class="btn btn-secondary mb-3">
← Back to Orders
</a>

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>Order <?php echo $order['order_number']; ?></h3>

</div>

<div class="card-body">

<div class="row">

<div class="col-md-6">

<h5>Customer Details</h5>

<p><strong>Name:</strong>
<?php echo htmlspecialchars($order['fullname']); ?></p>

<p><strong>Email:</strong>
<?php echo htmlspecialchars($order['email']); ?></p>

<p><strong>Phone:</strong>
<?php echo htmlspecialchars($order['phone']); ?></p>

<p><strong>Address:</strong><br>
<?php echo nl2br(htmlspecialchars($order['address'])); ?></p>

<p><strong>Payment:</strong>
<?php echo htmlspecialchars($order['payment_method']); ?></p>

</div>

<div class="col-md-6">

<h5>Order Information</h5>

<p><strong>Status:</strong>
<span class="badge bg-success">
<?php echo htmlspecialchars($order['status']); ?>
</span></p>

<p><strong>Total:</strong>

Ksh <?php echo number_format($order['total'],2); ?>

</p>

<p><strong>Date:</strong>

<?php echo date("d M Y H:i",strtotime($order['created_at'])); ?>

</p>

</div>

</div>

<hr>

<h4>Products Ordered</h4>

<table class="table table-bordered">

<thead>

<tr>

<th>Image</th>

<th>Product</th>

<th>Quantity</th>

<th>Price</th>

<th>Subtotal</th>

</tr>

</thead>

<tbody>

<?php while($item=mysqli_fetch_assoc($items)): ?>

<tr>

<td width="80">

<img src="../<?php echo $item['image']; ?>"
width="70">

</td>

<td>

<?php echo htmlspecialchars($item['product_name']); ?>

</td>

<td>

<?php echo $item['quantity']; ?>

</td>

<td>

Ksh <?php echo number_format($item['price'],2); ?>

</td>

<td>

Ksh <?php echo number_format($item['price']*$item['quantity'],2); ?>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>