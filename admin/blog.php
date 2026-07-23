<?php
require_once "../includes/db.php";

if (!is_logged_in() || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$conn = db_connect();

$message = "";

/* Delete Blog */
if(isset($_GET['delete'])){

    $id=(int)$_GET['delete'];

    mysqli_query($conn,"DELETE FROM blog_posts WHERE id=$id");

    $message="Blog deleted successfully.";

}

/* Add Blog */

if($_SERVER['REQUEST_METHOD']=="POST"){

    $title=trim($_POST['title']);

    $content=trim($_POST['content']);

    $status=$_POST['status'];

    $author=$_SESSION['user']['fullname'];

    $image="";

    if(!empty($_FILES['image']['name'])){

        if(!is_dir("../uploads")){
            mkdir("../uploads",0777,true);
        }

        $filename=time()."_".basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../uploads/".$filename
        );

        $image="uploads/".$filename;

    }

    $stmt=mysqli_prepare($conn,"
    INSERT INTO blog_posts
    (title,image,content,author,status)
    VALUES
    (?,?,?,?,?)
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $title,
        $image,
        $content,
        $author,
        $status
    );

    mysqli_stmt_execute($stmt);

    $message="Blog published successfully.";

}

$blogs=mysqli_query($conn,"
SELECT *
FROM blog_posts
ORDER BY created_at DESC
");
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>

<main>

<section class="container">

<div class="section-title">

<span>Admin</span>

<h2>Manage Blog Posts</h2>

</div>

<?php if($message): ?>

<div class="alert alert-success">

<?php echo $message; ?>

</div>

<?php endif; ?>

<div class="card card-vertical">

<h3>Add New Blog</h3>

<form method="POST" enctype="multipart/form-data">

<label>Title</label>

<input
type="text"
name="title"
required>

<label>Featured Image</label>

<input
type="file"
name="image">

<label>Content</label>

<textarea
name="content"
rows="8"
required></textarea>

<label>Status</label>

<select name="status">

<option value="Published">Published</option>

<option value="Draft">Draft</option>

</select>

<br><br>

<button class="btn">

Publish Blog

</button>

</form>

</div>

<br>

<div class="card card-vertical">

<h3>Existing Blog Posts</h3>

<table class="admin-table">

<thead>

<tr>

<th>ID</th>

<th>Image</th>

<th>Title</th>

<th>Status</th>

<th>Author</th>

<th>Date</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($blog=mysqli_fetch_assoc($blogs)): ?>

<tr>

<td><?php echo $blog['id']; ?></td>

<td>

<?php if($blog['image']): ?>

<img
src="../<?php echo $blog['image']; ?>"
width="70">

<?php endif; ?>

</td>

<td><?php echo escape($blog['title']); ?></td>

<td><?php echo $blog['status']; ?></td>

<td><?php echo escape($blog['author']); ?></td>

<td><?php echo date("d M Y",strtotime($blog['created_at'])); ?></td>

<td>

<a
class="btn"
style="background:red;color:white;"
href="?delete=<?php echo $blog['id'];?>"
onclick="return confirm('Delete this post?')">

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