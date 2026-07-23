<?php
require_once "../includes/db.php";

if (!is_logged_in() || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$conn = db_connect();

$message = "";

/* Delete customer */
if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    // Prevent deleting admin accounts
    mysqli_query($conn, "DELETE FROM users WHERE id=$id AND role='customer'");

    $message = "Customer deleted successfully.";
}

$sql = "
SELECT
    u.id,
    u.fullname,
    u.email,

    COUNT(o.id) AS total_orders,

    MAX(o.created_at) AS last_order

FROM users u

LEFT JOIN orders o
ON u.id = o.user_id

WHERE u.role='customer'

GROUP BY u.id

ORDER BY u.fullname ASC
";

$result = mysqli_query($conn, $sql);

include "../includes/header.php";
include "../includes/navbar.php";
?>

<main>

<section class="container">

<div class="section-title">

<span>Admin</span>

<h2>Customers</h2>

</div>

<?php if($message): ?>

<div style="
background:#d4edda;
padding:15px;
border-radius:8px;
color:#155724;
margin-bottom:20px;
">

<?php echo $message; ?>

</div>

<?php endif; ?>

<div class="card card-vertical">

<table class="admin-table">

<thead>

<tr>

<th>Name</th>

<th>Email</th>

<th>Orders</th>

<th>Last Order</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php if(mysqli_num_rows($result)>0): ?>

<?php while($customer=mysqli_fetch_assoc($result)): ?>

<tr>

<td>

<?php echo escape($customer['fullname']); ?>

</td>

<td>

<?php echo escape($customer['email']); ?>

</td>

<td>

<?php echo $customer['total_orders']; ?>

</td>

<td>

<?php
echo $customer['last_order']
    ? date("d M Y", strtotime($customer['last_order']))
    : "No Orders";
?>

</td>

<td>

<a
class="btn btn-danger"
href="?delete=<?php echo $customer['id']; ?>"
onclick="return confirm('Delete this customer?')">

Delete

</a>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="5" style="text-align:center;">

No customers found.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</section>

</main>

<?php include "../includes/footer.php"; ?>