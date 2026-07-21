<?php
require_once "includes/db.php";

$conn = db_connect();

if (isset($_SESSION['user'])) {

    if ($_SESSION['user']['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: profile.php");
    }

    exit;
}

$errors = [];
$success = "";

$fullname = "";
$email = "";
$phone = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (empty($fullname) || empty($email) || empty($password)) {

        $errors[] = "Please fill in all required fields.";

    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errors[] = "Invalid email address.";

    }

    if (strlen($password) < 6) {

        $errors[] = "Password must be at least 6 characters.";

    }

    if ($password != $confirm) {

        $errors[] = "Passwords do not match.";

    }

    // Check existing email
    $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email=? LIMIT 1");
    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    $result = mysqli_stmt_get_result($check);

    if (mysqli_num_rows($result) > 0) {

        $errors[] = "Email already exists.";

    }

    if (empty($errors)) {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn,
            "INSERT INTO users(fullname,email,phone,password,role)
             VALUES(?,?,?,?,?)");

        $role = "customer";

        mysqli_stmt_bind_param(
            $stmt,
            "sssss",
            $fullname,
            $email,
            $phone,
            $hashedPassword,
            $role
        );

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['success'] =
                "Account created successfully. Please login.";

            header("Location: login.php");
            exit;

        } else {

            $errors[] = "Registration failed. Please try again.";

        }

    }

}

include "includes/header.php";
include "includes/navbar.php";
?>

<main>

<section class="register-section">

<div class="container">

<div class="register-card">

<h2>Create Account</h2>

<p>Join Fresh Harvest Fruits today.</p>

<?php if(!empty($errors)): ?>

<div class="alert alert-danger">

<?php foreach($errors as $error): ?>

<p><?php echo escape($error); ?></p>

<?php endforeach; ?>

</div>

<?php endif; ?>

<form method="POST">

<label>Full Name *</label>

<input
type="text"
name="fullname"
value="<?php echo escape($fullname); ?>"
required>

<label>Email *</label>

<input
type="email"
name="email"
value="<?php echo escape($email); ?>"
required>

<label>Phone</label>

<input
type="text"
name="phone"
value="<?php echo escape($phone); ?>">

<label>Password *</label>

<input
type="password"
name="password"
required>

<label>Confirm Password *</label>

<input
type="password"
name="confirm_password"
required>

<button
type="submit"
class="btn-register">

Create Account

</button>

</form>

<p style="margin-top:20px;">

Already have an account?

<a href="login.php">

Login Here

</a>

</p>

</div>

</div>

</section>

</main>

<style>

.register-section{

padding:60px 20px;

background:#f5fff5;

}

.register-card{

max-width:600px;

margin:auto;

background:white;

padding:35px;

border-radius:15px;

box-shadow:0 10px 30px rgba(0,0,0,.08);

}

.register-card h2{

text-align:center;

color:#2E7D32;

margin-bottom:10px;

}

.register-card p{

text-align:center;

margin-bottom:20px;

}

.register-card label{

display:block;

margin-top:15px;

font-weight:600;

}

.register-card input{

width:100%;

padding:12px;

border:1px solid #ddd;

border-radius:8px;

margin-top:6px;

}

.btn-register{

margin-top:25px;

width:100%;

padding:14px;

border:none;

background:#2E7D32;

color:white;

font-size:17px;

border-radius:8px;

cursor:pointer;

}

.btn-register:hover{

background:#1B5E20;

}

.alert{

background:#FFEBEE;

padding:12px;

border-left:4px solid red;

margin-bottom:20px;

}

</style>

<?php include "includes/footer.php"; ?>