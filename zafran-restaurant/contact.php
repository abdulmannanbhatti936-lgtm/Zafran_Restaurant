<?php include 'includes/header.php'; ?>

<div class="page-hero">
    <h1>Get in <em>Touch</em></h1>
    <p>We'd love to hear from you</p>
</div>

<section class="contact-section section">
    <?php if (isset($_GET['success'])): ?>
        <div class="alert-success">✓ Message received! We'll get back to you shortly.</div>
    <?php endif; ?>

    <div class="contact-container">
        <div class="contact-info">
            <h3>Visit Us</h3>
            <p>123 Gulberg III, Lahore, Pakistan</p>
            <h3>Call Us</h3>
            <p>+92 319 9712130</p>
            <h3>Email Us</h3>
            <p>hello@zafran.pk</p>
            <h3>Opening Hours</h3>
            <p>Mon–Thu: 12PM–10PM<br>Fri–Sat: 12PM–11:30PM<br>Sun: 1PM–9PM</p>
        </div>

        <form class="contact-form" action="actions/save_contact.php" method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Your Name *</label>
                    <input type="text" name="name" placeholder="Ali Hassan" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" placeholder="ali@example.com" required>
                </div>
            </div>
            <div class="form-group">
                <label>Subject</label>
                <input type="text" name="subject" placeholder="Feedback, Inquiry, etc.">
            </div>
            <div class="form-group">
                <label>Message *</label>
                <textarea name="message" rows="6" placeholder="Your message here..." required></textarea>
            </div>
            <button type="submit" class="btn-primary full-width">Send Message</button>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>