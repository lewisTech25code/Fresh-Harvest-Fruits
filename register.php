<?php
require_once "includes/db.php";
$conn = db_connect();
$errors = [];
$fullname = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if (!$fullname || !$email || !$password) {
        $errors[] = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please use a valid email address.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = 'This email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = mysqli_prepare($conn, "INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($insert, 'sss', $fullname, $email, $hash);
            mysqli_stmt_execute($insert);
            $_SESSION['user'] = [
                'id' => mysqli_insert_id($conn),
                'fullname' => $fullname,
                'email' => $email,
            ];
            header('Location: profile.php');
            exit;
        }
    }
}
include "includes/header.php";
include "includes/navbar.php";
?>
<main>
    <section>
        <div class="container section-title">
            <span>Register</span>
            <h2>Create your Fresh Harvest account</h2>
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
                <form action="register.php" method="post" class="form-field">
                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname" value="<?php echo escape($fullname); ?>" placeholder="Your full name" required>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo escape($email); ?>" placeholder="hello@example.com" required>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a password" required>
                    <button class="btn" type="submit">Create account</button>
                </form>
                <p style="margin-top:1rem;">Already registered? <a href="login.php">Login here</a>.</p>
            </div>
        </div>
    </section>
</main>
<?php include "includes/footer.php"; ?>