<?php
require_once "../includes/db.php";

if (!is_logged_in() || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$conn = db_connect();

$message = "";
$error = "";

// Get categories
$categories = mysqli_query($conn, "SELECT id, category_name FROM categories ORDER BY category_name ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_name = trim($_POST['product_name']);
    $category_id  = intval($_POST['category_id']);
    $price        = floatval($_POST['price']);
    $quantity     = intval($_POST['quantity']);
    $unit         = trim($_POST['unit']);
    $description  = trim($_POST['description']);

    $image = "";

    if (!empty($_FILES['image']['name'])) {

        $uploadDir = "../uploads/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $filename = time() . "_" . basename($_FILES["image"]["name"]);
        $target = $uploadDir . $filename;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
            $image = "uploads/" . $filename;
        }
    }

    $stmt = mysqli_prepare($conn,"
        INSERT INTO products
        (category_id, product_name, description, price, quantity, unit, image)
        VALUES
        (?, ?, ?, ?, ?, ?, ?)
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "issdiss",
        $category_id,
        $product_name,
        $description,
        $price,
        $quantity,
        $unit,
        $image
    );

    if (mysqli_stmt_execute($stmt)) {

        $message = "✅ Product added successfully.";

    } else {

        $error = mysqli_error($conn);

    }

}
?>

<?php include "../includes/header.php"; ?>

<?php include "../includes/navbar.php"; ?>

<main>

<section class="container">

<div class="section-title">

<span>Admin</span>

<h2>Add New Product</h2>

</div>

<?php if($message): ?>

<div class="alert alert-success">

<?php echo $message; ?>

</div>

<?php endif; ?>

<?php if($error): ?>

<div class="alert alert-danger">

<?php echo $error; ?>

</div>

<?php endif; ?>

<div class="card card-vertical">

<form method="POST" enctype="multipart/form-data">

<label>Product Name</label>

<input
type="text"
name="product_name"
required>

<label>Category</label>

<select name="category_id" required>

<option value="">Select Category</option>

<?php while($cat=mysqli_fetch_assoc($categories)): ?>

<option value="<?php echo $cat['id']; ?>">

<?php echo htmlspecialchars($cat['category_name']); ?>

</option>

<?php endwhile; ?>

</select>

<label>Price (Ksh)</label>

<input
type="number"
step="0.01"
name="price"
required>

<label>Quantity</label>

<input
type="number"
name="quantity"
required>

<label>Unit</label>

<input
type="text"
name="unit"
placeholder="Kg, Bottle, Box"
required>

<label>Description</label>

<textarea
name="description"
rows="5"
required></textarea>

<label>Product Image</label>

<input
type="file"
name="image"
accept="image/*">

<br><br>

<button class="btn" type="submit">

Add Product

</button>

</form>

</div>

</section>

</main>

<?php include "../includes/footer.php"; ?>