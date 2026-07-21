<?php
include 'config.php';
include 'includes/header.php';
include 'includes/navbar.php';

$search = "";
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$sql = "
SELECT p.*, c.category_name
FROM products p
LEFT JOIN categories c ON p.category_id = c.id
WHERE
p.product_name LIKE '%$search%'
OR
p.description LIKE '%$search%'
OR
c.category_name LIKE '%$search%'
ORDER BY p.product_name ASC
";
?>

<div class="container mt-5">

    <h2 class="text-center mb-4">Our Fresh Products</h2>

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
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){

$image = !empty($row['image']) ? $row['image'] : 'assets/images/no-image.png';

?>

<div class="col-md-4 mb-4">

<div class="card shadow h-100">

<img src="<?php echo $image; ?>"
style="height:250px;object-fit:cover;"
class="card-img-top">

<div class="card-body">

<h4><?php echo htmlspecialchars($row['product_name']); ?></h4>

<p>

<strong>Category:</strong>

<?php echo htmlspecialchars($row['category_name'] ?? 'Uncategorized'); ?>

</p>

<p>

<?php echo htmlspecialchars(substr($row['description'],0,120)); ?>

</p>

<h5 style="color:green;">

Ksh <?php echo number_format($row['price'],2); ?>

</h5>

<p>

Stock:

<?php echo (int)$row['quantity']; ?>

<?php echo htmlspecialchars($row['unit']); ?>

</p>

<a href="cart.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning">

Add to Cart

</a>

</div>

</div>

</div>

<?php

}

}else{

echo "<div class='col-12'><h3>No products found.</h3></div>";

}

?>

</div>

</div>

<?php include 'includes/footer.php'; ?>