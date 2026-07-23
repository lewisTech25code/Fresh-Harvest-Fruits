<?php
require_once "../includes/db.php";

if (!is_admin()) {
    header("Location: ../login.php");
    exit;
}

$conn = db_connect();

$sql = "
SELECT
    o.id,
    o.order_number,
    o.total,
    o.phone,
    o.address,
    o.payment_method,
    o.status,
    o.created_at,
    u.fullname
FROM orders o
LEFT JOIN users u ON o.user_id = u.id
ORDER BY o.created_at DESCs
";

$result = mysqli_query($conn, $sql);

include "../includes/header.php";
?>

<div class="container mt-5">

<h2>📦 Orders Management</h2>

<table class="table table-bordered table-striped">

<thead>

<tr>

<th>Order #</th>

<th>Customer</th>

<th>Phone</th>

<th>Total</th>

<th>Status</th>

<th>Date</th>

<th>Actions</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)): ?>

<tr>

<td><?php echo $row['order_number']; ?></td>

<td><?php echo $row['fullname']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td>Ksh <?php echo number_format($row['total'],2); ?></td>

<td>

<?php

$status=$row['status'];

$color="secondary";

if($status=="Pending") $color="warning";
if($status=="Approved") $color="primary";
if($status=="Preparing") $color="info";
if($status=="Out for Delivery") $color="dark";
if($status=="Delivered") $color="success";
if($status=="Cancelled") $color="danger";

?>

<span class="badge bg-<?php echo $color; ?>">

<?php echo $status; ?>

</span>

</td>

<td>

<?php echo date("d M Y",strtotime($row['created_at'])); ?>

</td>

<td>

<a href="view_order.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success">

View

</a>

<a href="update_order.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">

Update

</a>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

<?php include "../includes/footer.php"; ?>