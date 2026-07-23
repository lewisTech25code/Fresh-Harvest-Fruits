<?php
require_once "includes/db.php";
require_once "includes/csrf.php";

$conn = db_connect();

include 'includes/header.php';
include 'includes/navbar.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$sql = "
    SELECT p.*, c.category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE
        p.product_name LIKE ?
        OR p.description LIKE ?
        OR c.category_name LIKE ?
    ORDER BY p.product_name ASC
";

$stmt = mysqli_prepare($conn, $sql);
$like = '%' . $search . '%';
mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$cart_message = $_SESSION['cart_message'] ?? '';
unset($_SESSION['cart_message']);
?>

<div class="container mt-5">

    <h2 class="text-center mb-4">Our Fresh Products</h2>

    <?php if ($cart_message): ?>
        <div class="form-success"><?php echo htmlspecialchars($cart_message); ?></div>
    <?php endif; ?>

    <form method="GET" class="mb-4">
        <div style="display:flex; gap:10px;">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search fruits or juices..."
                value="<?php echo htmlspecialchars($search); ?>"
            >

            <button class="btn btn-success">
                Search
            </button>
        </div>
    </form>

    <div class="row">

<?php

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

        $image = !empty($row['image']) ? $row['image'] : 'assets/images/no-image.png';
?>

<div class="col-md-4 mb-4">

<div class="card shadow h-100">

<img src="<?php echo htmlspecialchars($image); ?>"
style="height:250px;object-fit:cover;"
class="card-img-top">

<div class="card-body">

<h4><?php echo htmlspecialchars($row['product_name']); ?></h4>

<p>

<strong>Category:</strong>

<?php echo htmlspecialchars($row['category_name'] ?? 'Uncategorized'); ?>

</p>

<p>

<?php echo htmlspecialchars(substr($row['description'], 0, 120)); ?>

</p>

<h5 style="color:green;">

Ksh <?php echo number_format($row['price'], 2); ?>

</h5>

<p>

Stock:

<?php echo (int)$row['quantity']; ?>

<?php echo htmlspecialchars($row['unit']); ?>

</p>

<form method="POST" action="add_to_cart.php">
    <?php csrf_field(); ?>
    <input type="hidden" name="product_id" value="<?php echo (int)$row['id']; ?>">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="btn btn-warning">
        Add to Cart
    </button>
</form>

</div>

</div>

</div>

<?php
    }
} else {
    echo "<div class='col-12'><h3>No products found.</h3></div>";
}
?>

</div>
</div>

<?php include 'includes/footer.php'; ?>