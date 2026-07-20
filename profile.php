<?php
require_once "includes/db.php";
if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}
$conn = db_connect();
$user = $_SESSION['user'];
$stmt = mysqli_prepare($conn, "SELECT fullname, email, phone, address, created_at FROM users WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $user['id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$profile = mysqli_fetch_assoc($result);
include "includes/header.php";
include "includes/navbar.php";
?>
<main>
    <section>
        <div class="container section-title">
            <span>Profile</span>
            <h2>Your Fresh Harvest account</h2>
        </div>
        <div class="grid grid-2">
            <div class="card card-vertical">
                <h3>Account Information</h3>
                <p><strong>Name:</strong> <?php echo escape($profile['fullname']); ?></p>
                <p><strong>Email:</strong> <?php echo escape($profile['email']); ?></p>
                <p><strong>Phone:</strong> <?php echo escape($profile['phone'] ?: 'Not provided'); ?></p>
                <p><strong>Address:</strong> <?php echo escape($profile['address'] ?: 'Not provided'); ?></p>
                <p><strong>Joined:</strong> <?php echo escape(date('F j, Y', strtotime($profile['created_at']))); ?></p>
            </div>
            <div class="card card-vertical">
                <h3>Account Actions</h3>
                <div class="admin-actions">
                    <a class="btn btn-secondary" href="orders.php">View Orders</a>
                    <a class="btn" href="logout.php">Logout</a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include "includes/footer.php"; ?>