<?php
require_once "includes/db.php";
$conn = db_connect();
$errors = [];
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if (!$email || !$password) {
        $errors[] = 'Please enter both email and password.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, fullname, email, password FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'fullname' => $user['fullname'],
                'email' => $user['email'],
            ];
            header('Location: profile.php');
            exit;
        }
        $errors[] = 'Invalid email or password.';
    }
}
include "includes/header.php";
include "includes/navbar.php";
?>
<main>
    <section>
        <div class="container section-title">
            <span>Login</span>
            <h2>Secure access to your Fresh Harvest account</h2>
        </div>
        <div class="container" style="max-width:520px;">
            <div class="card card-vertical">
                <?php if (!empty($errors)): ?>
                    <div class="card" style="border-left: 4px solid #ff9800; margin-bottom: 1rem;">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo escape($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <form action="login.php" method="post" class="form-field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo escape($email); ?>" placeholder="hello@example.com" required>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter password" required>
                    <button class="btn" type="submit">Login</button>
                </form>
                <p style="margin-top:1rem;">Don?t have an account? <a href="register.php">Register now</a>.</p>
            </div>
        </div>
    </section>
</main>
<?php include "includes/footer.php"; ?>