<?php
require_once "../includes/db.php";

$conn = db_connect();

$search = trim($_GET['search'] ?? '');

if ($search == '') {
    exit;
}

$searchTerm = "%{$search}%";

$stmt = mysqli_prepare($conn,"
SELECT
id,
product_name,
price,
image,
quantity,
unit
FROM products
WHERE product_name LIKE ?
ORDER BY product_name
LIMIT 8
");

mysqli_stmt_bind_param($stmt,"s",$searchTerm);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

while($row=mysqli_fetch_assoc($result)){

$image = !empty($row['image'])
? $row['image']
: 'assets/images/no-image.png';

?>

<div class="search-item">

<img src="<?php echo $image; ?>">

<div class="search-details">

<h5><?php echo htmlspecialchars($row['product_name']); ?></h5>

<p>

KSh <?php echo number_format($row['price']); ?>

</p>

</div>

<a
class="search-cart"
href="cart.php?id=<?php echo $row['id']; ?>">

Add

</a>

</div>

<?php

}