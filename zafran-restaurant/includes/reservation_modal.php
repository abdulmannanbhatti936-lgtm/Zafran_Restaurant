<!-- Reservation Modal -->
<div id="reservation-modal" class="modal">
    <div class="modal-overlay" id="modal-overlay"></div>
    <div class="modal-content glass-card">
        <button id="close-modal" class="close-btn">&times;</button>
        <div class="modal-header">
            <h2>Reserve a <em>Table</em></h2>
            <p>Experience the finest Lahori hospitality.</p>
        </div>
        <form id="reservation-form" class="reservation-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="res-name">Full Name <span class="label-hint">(required)</span></label>
                    <input type="text" name="name" id="res-name" placeholder="Your Name" required>
                    <span class="error-msg" id="error-name"></span>
                </div>
                <div class="form-group">
                    <label for="res-phone">Phone Number <span class="label-hint">(required)</span></label>
                    <input type="text" name="phone" id="res-phone" placeholder="03XX-XXXXXXX" required>
                    <span class="error-msg" id="error-phone"></span>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="res-date">Date <span class="label-hint">(required)</span></label>
                    <input type="date" name="date" id="res-date" min="<?= date('Y-m-d') ?>" required>
                    <span class="error-msg" id="error-date"></span>
                </div>
                <div class="form-group">
                    <label for="res-time">Time <span class="label-hint">(required)</span></label>
                    <input type="time" name="time" id="res-time" required>
                    <span class="error-msg" id="error-time"></span>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="res-guests">Number of Guests <span class="label-hint">(required)</span></label>
                    <input type="number" name="guests" id="res-guests" min="1" max="20" placeholder="How many guests?" required>
                    <span class="error-msg" id="error-guests"></span>
                </div>
                <div class="form-group">
                    <label for="res-email">Email <span class="label-hint">(optional)</span></label>
                    <input type="email" name="email" id="res-email" placeholder="Email (optional)">
                    <span class="error-msg" id="error-email"></span>
                </div>
            </div>

            <div class="form-group">
                <label for="res-message">Special Requests <span class="label-hint">(optional)</span></label>
                <textarea name="message" id="res-message" rows="3" placeholder="Any special requests? (optional)"></textarea>
            </div>

            <div class="form-footer">
                <button type="submit" id="submit-reservation" class="btn-primary full-width">
                    <span class="btn-text">Reserve My Table</span>
                    <span class="spinner" id="form-spinner" style="display: none;"></span>
                </button>
            </div>
            <div id="form-response" class="form-response"></div>
        </form>
    </div>
</div>
