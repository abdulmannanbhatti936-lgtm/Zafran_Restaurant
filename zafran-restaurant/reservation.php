<?php include 'includes/header.php'; ?>

<div class="page-hero">
    <h1>Reserve a <em>Table</em></h1>
    <p>We'll make your evening truly special</p>
</div>

<section class="reservation-section section">
    <?php if (isset($_GET['success'])): ?>
        <div class="alert-success">
            ✓ Thank you! Your reservation has been received. We'll confirm shortly.
        </div>
    <?php endif; ?>

    <div class="reservation-container">
        <div class="reservation-info">
            <h3>Dining Hours</h3>
            <div class="hours-list">
                <div class="hours-row"><span>Mon – Thu</span><span>12:00 PM – 10:00 PM</span></div>
                <div class="hours-row"><span>Fri – Sat</span><span>12:00 PM – 11:30 PM</span></div>
                <div class="hours-row"><span>Sunday</span><span>1:00 PM – 9:00 PM</span></div>
            </div>
            <h3>Contact Us</h3>
            <p>📞 +92 300 1234567</p>
            <p>📧 hello@zafran.pk</p>
            <p>📍 123 Gulberg III, Lahore</p>
        </div>

        <form class="reservation-form" action="actions/save_reservation.php" method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" placeholder="Ali Hassan" required>
                </div>
                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="tel" name="phone" placeholder="+92 300 0000000" required>
                </div>
            </div>
            <div class="form-group">
                <label>Email Address (Optional)</label>
                <input type="email" name="email" placeholder="ali@example.com">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Date *</label>
                    <input type="date" name="date" required min="<?= date('Y-m-d') ?>">
                </div>
                <div class="form-group">
                    <label>Time *</label>
                    <select name="time" required>
                        <option value="">Select time</option>
                        <?php
                        $times = ['12:00', '12:30', '13:00', '13:30', '14:00', '14:30', '15:00', '15:30', '19:00', '19:30', '20:00', '20:30', '21:00', '21:30', '22:00'];
                        foreach ($times as $t)
                            echo "<option value='$t'>$t</option>";
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Guests *</label>
                    <select name="guests" required>
                        <?php for ($i = 1; $i <= 12; $i++)
                            echo "<option value='$i'>$i Guest" . ($i > 1 ? 's' : '') . "</option>"; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Special Requests</label>
                <textarea name="message" rows="4"
                    placeholder="Any dietary requirements, allergies or special occasions?"></textarea>
            </div>
            <button type="submit" class="btn-primary full-width">Confirm Reservation</button>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>