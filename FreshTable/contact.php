<?php
require_once 'config.php';
require_once 'includes/functions.php';

$page_title = 'Contact';

$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message_text = trim($_POST['message'] ?? '');

    if ($name === '') {
        $errors[] = 'Please enter your name.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($message_text === '') {
        $errors[] = 'Please enter your message.';
    }

    if (empty($errors)) {
        // In a real application, you would send an email here
        $message = 'Thank you for your message! We will get back to you shortly.';
    }
}

require 'includes/header.php';
?>

<main class="page page-narrow">
    <p class="eyebrow">// contact.php</p>
    <h1>Contact Us</h1>

    <div class="contact-layout">
        <div class="contact-info">
            <h2>Get in Touch</h2>
            <div class="contact-item">
                <h3>Address</h3>
                <p>FreshTable Restaurant<br>
                123 Flavor Street<br>
                Culinary District, CA 90210</p>
            </div>
            <div class="contact-item">
                <h3>Phone</h3>
                <p>📞 (555) 123-4567</p>
            </div>
            <div class="contact-item">
                <h3>Email</h3>
                <p>📧 info@freshtable.com</p>
            </div>
            <div class="contact-item">
                <h3>Hours</h3>
                <p>
                    <strong>Mon-Fri:</strong> 11:00 AM - 10:00 PM<br>
                    <strong>Sat-Sun:</strong> 10:00 AM - 11:00 PM
                </p>
            </div>
        </div>

        <div class="contact-form-wrapper">
            <h2>Send a Message</h2>

            <?php if ($message): ?>
                <div class="form-errors" style="background: #10b981; border-color: #10b981;">
                    <p style="color: #fff;"><?= e($message) ?></p>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="form-errors">
                    <?php foreach ($errors as $err): ?>
                        <p><?= e($err) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="contact.php">
                <label>
                    <span>Name</span>
                    <input type="text" name="name" required placeholder="Your full name" value="<?= e($_POST['name'] ?? '') ?>">
                </label>
                <label>
                    <span>Email</span>
                    <input type="email" name="email" required placeholder="you@example.com" value="<?= e($_POST['email'] ?? '') ?>">
                </label>
                <label>
                    <span>Message</span>
                    <textarea name="message" rows="5" placeholder="Your question or feedback..."><?= e($_POST['message'] ?? '') ?></textarea>
                </label>
                <button type="submit" class="btn-primary btn-full">Send Message</button>
            </form>
        </div>
    </div>

    <div style="margin-top: 2rem; text-align: center; color: var(--text-dim); font-size: 0.9rem;">
        <p>For order-related inquiries, please visit our <a href="index.php">Menu</a> page to place an order or check your cart.</p>
    </div>
</main>

<?php require 'includes/footer.php'; ?>
<style>
.contact-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-top: 2rem;
}
.contact-info h2 {
    margin-bottom: 1.5rem;
}
.contact-item h3 {
    font-size: 0.9rem;
    color: var(--text-dim);
    margin-bottom: 0.25rem;
}
.contact-item p {
    margin: 0;
}
.contact-form-wrapper h2 {
    margin-bottom: 1.5rem;
}
.contact-form-wrapper label {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    margin-bottom: 1rem;
}
.contact-form-wrapper span {
    font-size: 0.85rem;
    color: var(--text-dim);
}
.contact-form-wrapper input, .contact-form-wrapper textarea {
    padding: 0.75rem;
    border-radius: 8px;
    border: 1px solid var(--border);
    font-size: 1rem;
}

@media (max-width: 768px) {
    .contact-layout { grid-template-columns: 1fr; }
}
</style>