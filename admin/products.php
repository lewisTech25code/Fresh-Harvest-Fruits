<?php
require_once "../includes/db.php";

if (!is_logged_in() || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$conn = db_connect();

$message = "";

/* Delete Product */

if(isset($_GET['delete'])){

    $id = (int)$_GET['delete'];

    mysqli_query($conn,"DELETE FROM products WHERE id=$id");

    $message = "Product deleted successfully.";

}

$sql = "

SELECT

p.id,
p.product_name,
p.price,
p.quantity,
p.unit,
p.image,

c.category_name

FROM products p

LEFT JOIN categories c

ON p.category_id=c.id

ORDER BY p.product_name ASC

";

$result = mysqli_query($conn,$sql);

include "../includes/header.php";
include "../includes/navbar.php";
?>

<main>

<section class="container">

<div class="section-title">

<span>Admin</span>

<h2>Products Management</h2>

</div>

<?php if($message): ?>

<div style="
background:#d4edda;
padding:15px;
color:#155724;
border-radius:8px;
margin-bottom:20px;
">

<?php echo $message; ?>

</div>

<?php endif; ?>

<div style="margin-bottom:20px;">

<a href="add_product.php" class="btn">

➕ Add New Product

</a>

</div>

<div class="card card-vertical">

<table class="admin-table">

<thead>

<tr>

<th>Image</th>

<th>Product</th>

<th>Category</th>

<th>Price</th>

<th>Stock</th>

<th>Actions</th>

</tr>

</thead>

<tbody>

<?php if(mysqli_num_rows($result)>0): ?>

<?php while($row=mysqli_fetch_assoc($result)): ?>

<tr>

<td>

<?php if($row['image']): ?>

<img
src="../<?php echo $row['image']; ?>"
style="
width:80px;
height:80px;
object-fit:cover;
border-radius:8px;
">

<?php else: ?>

No Image

<?php endif; ?>

</td>

<td>

<?php echo escape($row['product_name']); ?>

</td>

<td>

<?php echo escape($row['category_name']); ?>

</td>

<td>

Ksh <?php echo number_format($row['price'],2); ?>

</td>

<td>

<?php echo $row['quantity']." ".$row['unit']; ?>

</td>

<td>

<a
class="btn"
href="edit_product.php?id=<?php echo $row['id']; ?>">

Edit

</a>

<a
class="btn btn-danger"
href="?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this product?');">

Delete

</a>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="6" style="text-align:center;">

No products available.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</section>

</main>

<?php include "../includes/footer.php"; ?>