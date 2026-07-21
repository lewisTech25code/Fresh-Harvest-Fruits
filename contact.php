<?php
include "includes/header.php";
include "includes/navbar.php";
$success = '';
$errors = [];
$name = '';
$email = '';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if (!$name || !$email || !$message) {
        $errors[] = 'Please complete all fields before sending your message.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    } else {
        $success = 'Thanks, your message has been sent. We’ll respond soon.';
        $name = $email = $message = '';
    }
}
?>
<main>
    <section>
        <div class="container section-title">
            <span>Contact</span>
            <h2>Get in touch with Fresh Harvest for orders, partnerships, or support.</h2>
        </div>
        <div class="grid grid-2">
            <div class="card card-vertical">
                <h3>Send us a message</h3>
                <p>Our team is ready to help with delivery, product questions, catering, and business orders.</p>
                <?php if (!empty($errors)): ?>
                    <div class="form-error card" aria-live="polite">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo escape($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php elseif ($success): ?>
                    <div class="form-success card" aria-live="polite">
                        <p><?php echo escape($success); ?></p>
                    </div>
                <?php endif; ?>
                <form action="contact.php" method="post" class="form-field">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="<?php echo escape($name); ?>" placeholder="Your full name" required>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo escape($email); ?>" placeholder="hello@example.com" required>
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="6" placeholder="Tell us how we can help" required><?php echo escape($message); ?></textarea>
                    <button class="btn" type="submit">Send Message</button>
                </form>
            </div>
            <div class="card card-vertical dark-block">
                <h3>Contact details</h3>
                <p><strong>Phone:</strong> +1 234 567 890</p>
                <p><strong>Email:</strong> hello@ KEITT EXPORTERS LTD.com</p>
                <p><strong>Address:</strong> 122 Thika Road, Greenfield, CA</p>
                <p><strong>Hours:</strong> Mon - Fri, 7:00 AM - 10:00 PM</p>
                <div class="card-list">
                    <li>Wholesale inquiries</li>
                    <li>Custom fruit and juice programs</li>
                    <li>Event delivery support</li>
                    <li>Nutrition and product guidance</li>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include "includes/footer.php"; ?>