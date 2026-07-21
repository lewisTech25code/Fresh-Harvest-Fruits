<?php $cart_count = array_sum($_SESSION['cart'] ?? []); ?>
<nav class="main-nav">
    <div class="logo">
    <a href="<?= $root_url ?>/index.php">
        <img src="<?= $root_url ?>/assets/images/logo.png"
             alt="Fresh Harvest Logo"
             class="site-logo">

        <span> KEITT EXPORTERS LTD</span>
    </a>
</div>
    <div class="container nav">
        <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
            <i class="fas fa-bars"></i>
        </button>
        <ul class="nav-links" id="navLinks">
            <li><a href="<?php echo $root_url; ?>/index.php">Home</a></li>
            <li><a href="<?php echo $root_url; ?>/about.php">About</a></li>
            <li><a href="<?php echo $root_url; ?>/products.php">Products</a></li>
            <li><a href="<?php echo $root_url; ?>/services.php">Services</a></li>
            <li><a href="<?php echo $root_url; ?>/gallery.php">Gallery</a></li>
            <li><a href="<?php echo $root_url; ?>/blog.php">Blog</a></li>
            <li><a href="<?php echo $root_url; ?>/shop.php">Shop</a></li>
            <li><a href="<?php echo $root_url; ?>/contact.php">Contact</a></li>
            <li><a class="btn btn-outline" href="<?php echo $root_url; ?>/cart.php"><i class="fas fa-shopping-cart"></i> Cart<?php if ($cart_count): ?> (<?php echo $cart_count; ?>)<?php endif; ?></a></li>
            <?php if ($currentUser): ?>
                <li><a class="btn btn-outline" href="<?php echo $root_url; ?>/profile.php"><?php echo escape($currentUser['fullname']); ?></a></li>
                <li><a class="btn btn-outline" href="<?php echo $root_url; ?>/logout.php">Logout</a></li>
            <?php else: ?>
                <li><a class="btn btn-outline" href="<?php echo $root_url; ?>/login.php">Login</a></li>
                <li><a class="btn btn-outline" href="<?php echo $root_url; ?>/register.php">Sign Up</a></li>
            <?php endif; ?>
            <li><button class="mode-switch" id="themeToggle" type="button">
                <i class="fas fa-moon"></i>
                <span>Dark Mode</span>
            </button></li>
        </ul>
    </div>
</nav>