<?php

require_once "includes/db.php";

$conn = db_connect();

if (!$conn) {
    die("Database connection failed.");
}

// If already logged in
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: customer/dashboard.php");
    }
    exit;
}

$errors = [];
$email = "";<?php

require_once "includes/db.php";
require_once "includes/csrf.php";

$conn = db_connect();

if (!$conn) {
    die("Database connection failed.");
}

// If already logged in
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: customer/dashboard.php");
    }
    exit;
}

$errors = [];
$email = "";

// --- Basic rate limiting (per session) ---
$_SESSION['login_attempts'] = $_SESSION['login_attempts'] ?? 0;
$_SESSION['login_locked_until'] = $_SESSION['login_locked_until'] ?? 0;

$is_locked = time() < $_SESSION['login_locked_until'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($is_locked) {

        $wait = $_SESSION['login_locked_until'] - time();
        $errors[] = "Too many failed attempts. Try again in {$wait} seconds.";

    } elseif (!csrf_verify()) {

        $errors[] = "Your session expired. Please try again.";

    } else {

        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($email) || empty($password)) {

            $errors[] = "Please enter both email and password.";

        } else {

            $stmt = mysqli_prepare($conn, "SELECT id, fullname, email, password, role FROM users WHERE email=? LIMIT 1");

            mysqli_stmt_bind_param($stmt, "s", $email);

            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);

            $user = mysqli_fetch_assoc($result);

            if ($user && password_verify($password, $user['password'])) {

                // Reset attempts on success
                $_SESSION['login_attempts'] = 0;

                session_regenerate_id(true);

                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'fullname' => $user['fullname'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ];

                // Remember Me
                if (isset($_POST['remember'])) {
                    setcookie(
                        "remember_email",
                        $user['email'],
                        time() + (86400 * 30),
                        "/",
                        "",
                        true,   // secure - only sent over HTTPS
                        true    // httponly
                    );
                }

                // Return to page before login
                if (isset($_SESSION['redirect_after_login'])) {

                    $redirect = $_SESSION['redirect_after_login'];

                    unset($_SESSION['redirect_after_login']);

                    header("Location: " . $redirect);
                    exit;
                }

                // Role redirect
                if ($user['role'] === 'admin') {

                    // Temporary until admin dashboard is built
                    header("Location: profile.php");

                } else {

                    header("Location: profile.php");

                }

                exit;

            } else {

                $_SESSION['login_attempts']++;

                if ($_SESSION['login_attempts'] >= 5) {
                    $_SESSION['login_locked_until'] = time() + 60; // 60s lockout
                    $_SESSION['login_attempts'] = 0;
                    $errors[] = "Too many failed attempts. Try again in 60 seconds.";
                } else {
                    $errors[] = "Invalid email or password.";
                }
            }
        }
    }
}

include "includes/header.php";
include "includes/navbar.php";
?>

<main>

<section class="login-section">

<div class="container">

<div class="login-card">

<h2>Welcome Back 🍎</h2>

<p>Login to continue shopping at Fresh Harvest Fruits.</p>

<?php if(!empty($errors)): ?>

<div class="alert alert-danger">

<?php foreach($errors as $error): ?>

<p><?php echo escape($error); ?></p>

<?php endforeach; ?>

</div>

<?php endif; ?>

<form action="" method="POST">

<?php csrf_field(); ?>

<label>Email Address</label>

<input
type="email"
name="email"
placeholder="Enter Email"
value="<?php echo escape($email); ?>"
required>

<label>Password</label>

<div class="password-wrapper">

<input
type="password"
name="password"
id="password"
placeholder="Enter Password"
required>

<button
type="button"
class="toggle-password"
onclick="togglePassword()">

👁

</button>

</div>

<div class="login-options">

<label>

<input
type="checkbox"
name="remember">

Remember Me

</label>

<a href="forgot_password.php">

Forgot Password?

</a>

</div>

<button
type="submit"
class="btn login-btn">

Login

</button>

</form>

<hr>

<p>

Don't have an account?

<a href="register.php">

Create Account

</a>

</p>

</div>

</div>

</section>

</main>

<script>

function togglePassword(){

const password=document.getElementById("password");

if(password.type==="password"){

password.type="text";

}else{

password.type="password";

}

}

</script>

<style>

.login-section{

padding:70px 20px;

background:#f8fff5;

}

.login-card{

max-width:500px;

margin:auto;

background:white;

padding:40px;

border-radius:15px;

box-shadow:0 10px 30px rgba(0,0,0,.08);

}

.login-card h2{

text-align:center;

color:#2e7d32;

margin-bottom:10px;

}

.login-card p{

text-align:center;

margin-bottom:25px;

}

.login-card label{

display:block;

margin-top:15px;

font-weight:600;

}

.login-card input{

width:100%;

padding:12px;

margin-top:6px;

border:1px solid #ddd;

border-radius:8px;

}

.password-wrapper{

position:relative;

}

.toggle-password{

position:absolute;

right:10px;

top:50%;

transform:translateY(-50%);

border:none;

background:none;

cursor:pointer;

font-size:18px;

}

.login-options{

display:flex;

justify-content:space-between;

margin-top:15px;

margin-bottom:20px;

font-size:14px;

}

.login-btn{

width:100%;

padding:14px;

background:#4CAF50;

color:white;

border:none;

border-radius:8px;

font-size:17px;

cursor:pointer;

}

.login-btn:hover{

background:#2e7d32;

}

.alert{

padding:12px;

background:#ffebee;

border-left:5px solid red;

margin-bottom:20px;

}

</style>

<?php include "includes/footer.php"; ?>

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {

        $errors[] = "Please enter both email and password.";

    } else {

        $stmt = mysqli_prepare($conn, "SELECT id, fullname, email, password, role FROM users WHERE email=? LIMIT 1");

        mysqli_stmt_bind_param($stmt, "s", $email);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user'] = [
                'id' => $user['id'],
                'fullname' => $user['fullname'],
                'email' => $user['email'],
                'role' => $user['role']
            ];

            // Remember Me
            if (isset($_POST['remember'])) {
                setcookie(
                    "remember_email",
                    $user['email'],
                    time() + (86400 * 30),
                    "/"
                );
            }

            // Return to page before login
            if (isset($_SESSION['redirect_after_login'])) {

                $redirect = $_SESSION['redirect_after_login'];

                unset($_SESSION['redirect_after_login']);

                header("Location: " . $redirect);
                exit;
            }

            // Role redirect
            if ($user['role'] === 'admin') {

    // Temporary until admin dashboard is built
    header("Location: profile.php");

} else {

    header("Location: profile.php");

}

exit;

        } else {

            $errors[] = "Invalid email or password.";

        }

    }

}

include "includes/header.php";
include "includes/navbar.php";
?>

<main>

<section class="login-section">

<div class="container">

<div class="login-card">

<h2>Welcome Back 🍎</h2>

<p>Login to continue shopping at Fresh Harvest Fruits.</p>

<?php if(!empty($errors)): ?>

<div class="alert alert-danger">

<?php foreach($errors as $error): ?>

<p><?php echo escape($error); ?></p>

<?php endforeach; ?>

</div>

<?php endif; ?>

<form action="" method="POST">

<label>Email Address</label>

<input
type="email"
name="email"
placeholder="Enter Email"
value="<?php echo escape($email); ?>"
required>

<label>Password</label>

<div class="password-wrapper">

<input
type="password"
name="password"
id="password"
placeholder="Enter Password"
required>

<button
type="button"
class="toggle-password"
onclick="togglePassword()">

👁

</button>

</div>

<div class="login-options">

<label>

<input
type="checkbox"
name="remember">

Remember Me

</label>

<a href="forgot_password.php">

Forgot Password?

</a>

</div>

<button
type="submit"
class="btn login-btn">

Login

</button>

</form>

<hr>

<p>

Don't have an account?

<a href="register.php">

Create Account

</a>

</p>

</div>

</div>

</section>

</main>

<script>

function togglePassword(){

const password=document.getElementById("password");

if(password.type==="password"){

password.type="text";

}else{

password.type="password";

}

}

</script>

<style>

.login-section{

padding:70px 20px;

background:#f8fff5;

}

.login-card{

max-width:500px;

margin:auto;

background:white;

padding:40px;

border-radius:15px;

box-shadow:0 10px 30px rgba(0,0,0,.08);

}

.login-card h2{

text-align:center;

color:#2e7d32;

margin-bottom:10px;

}

.login-card p{

text-align:center;

margin-bottom:25px;

}

.login-card label{

display:block;

margin-top:15px;

font-weight:600;

}

.login-card input{

width:100%;

padding:12px;

margin-top:6px;

border:1px solid #ddd;

border-radius:8px;

}

.password-wrapper{

position:relative;

}

.toggle-password{

position:absolute;

right:10px;

top:50%;

transform:translateY(-50%);

border:none;

background:none;

cursor:pointer;

font-size:18px;

}

.login-options{

display:flex;

justify-content:space-between;

margin-top:15px;

margin-bottom:20px;

font-size:14px;

}

.login-btn{

width:100%;

padding:14px;

background:#4CAF50;

color:white;

border:none;

border-radius:8px;

font-size:17px;

cursor:pointer;

}

.login-btn:hover{

background:#2e7d32;

}

.alert{

padding:12px;

background:#ffebee;

border-left:5px solid red;

margin-bottom:20px;

}

</style>

<?php include "includes/footer.php"; ?>