<?php
require_once "../includes/db.php";

if (!is_logged_in() || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$conn = db_connect();

$message = "";

/* Add Category */
if(isset($_POST['add_category'])){

    $category = trim($_POST['category_name']);

    if($category!=""){

        $stmt = mysqli_prepare($conn,"
            INSERT INTO categories(category_name)
            VALUES(?)
        ");

        mysqli_stmt_bind_param($stmt,"s",$category);

        mysqli_stmt_execute($stmt);

        $message="Category added successfully.";

    }

}

/* Delete Category */
if(isset($_GET['delete'])){

    $id=(int)$_GET['delete'];

    mysqli_query($conn,"DELETE FROM categories WHERE id=$id");

    $message="Category deleted successfully.";

}

/* Update Category */
if(isset($_POST['update_category'])){

    $id=(int)$_POST['id'];

    $category=trim($_POST['category_name']);

    $stmt=mysqli_prepare($conn,"
        UPDATE categories
        SET category_name=?
        WHERE id=?
    ");

    mysqli_stmt_bind_param($stmt,"si",$category,$id);

    mysqli_stmt_execute($stmt);

    $message="Category updated successfully.";

}

$categories=mysqli_query($conn,"
SELECT *
FROM categories
ORDER BY category_name ASC
");

include "../includes/header.php";
include "../includes/navbar.php";
?>

<main>

<section class="container">

<div class="section-title">

<span>Admin</span>

<h2>Manage Categories</h2>

</div>

<?php if($message): ?>

<div style="
padding:15px;
background:#d4edda;
color:#155724;
margin-bottom:20px;
border-radius:8px;
">

<?php echo $message; ?>

</div>

<?php endif; ?>

<div class="card card-vertical">

<h3>Add New Category</h3>

<form method="POST">

<input
type="text"
name="category_name"
placeholder="Category Name"
required>

<br><br>

<button
class="btn"
name="add_category">

Add Category

</button>

</form>

</div>

<br>

<div class="card card-vertical">

<h3>Existing Categories</h3>

<table class="admin-table">

<thead>

<tr>

<th>ID</th>

<th>Category</th>

<th width="250">Actions</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($categories)): ?>

<tr>

<td>

<?php echo $row['id']; ?>

</td>

<td>

<form method="POST" style="display:flex;gap:10px;">

<input
type="hidden"
name="id"
value="<?php echo $row['id']; ?>">

<input
type="text"
name="category_name"
value="<?php echo htmlspecialchars($row['category_name']); ?>">

<button
class="btn"
name="update_category">

Update

</button>

</form>

</td>

<td>

<a
class="btn btn-danger"
href="?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this category?')">

Delete

</a>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</section>

</main>

<?php include "../includes/footer.php"; ?>