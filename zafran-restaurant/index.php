<?php include 'includes/header.php'; ?>


<!-- HERO -->
<section class="hero">
    <div class="hero-bg">
        <img src="https://images.unsplash.com/photo-1514190051997-0f6f39ca5cde?w=1600&q=80" alt="Restaurant ambiance">
        <div class="hero-overlay"></div>
    </div>
    <div class="hero-content">
        <p class="hero-sub">Est. 2018 · Lahore, Pakistan</p>
        <h1>Where Flavour<br><em>Meets Artistry</em></h1>
        <p class="hero-desc">Experience the finest culinary journey crafted from the heart of Pakistan's rich food
            culture.</p>
        <div class="hero-btns">
            <a href="reservation.php" class="btn-primary">Reserve a Table</a>
            <a href="menu.php" class="btn-outline">View Our Menu</a>
        </div>
    </div>
    <div class="hero-scroll">↓ scroll</div>
</section>

<!-- STATS BAR -->
<section class="stats-bar">
    <div class="stat"><span class="stat-num">12+</span><span class="stat-label">Years of Excellence</span></div>
    <div class="stat"><span class="stat-num">80+</span><span class="stat-label">Signature Dishes</span></div>
    <div class="stat"><span class="stat-num">4.9★</span><span class="stat-label">Guest Rating</span></div>
    <div class="stat"><span class="stat-num">50k+</span><span class="stat-label">Happy Guests</span></div>
</section>

<!-- ABOUT TEASER -->
<section class="about-teaser section">
    <div class="about-img">
        <img src="https://images.unsplash.com/photo-1600565193348-f74bd3c7ccdf?w=800&q=80" alt="Chef">
        <div class="about-badge"><span>Chef's</span><span>Pick</span></div>
    </div>
    <div class="about-text">
        <p class="section-tag">Our Story</p>
        <h2>A Legacy Built on<br><em>Authentic Flavour</em></h2>
        <p>Since 2018, Zafran has been a sanctuary for food lovers seeking the perfect blend of traditional Pakistani
            recipes and contemporary culinary techniques. Every dish is a tribute to our heritage.</p>
        <p>Our head chef brings over 20 years of expertise, transforming the finest local ingredients into unforgettable
            dining experiences.</p>
        <a href="about.php" class="btn-primary">Discover Our Story</a>
    </div>
</section>

<!-- FEATURED MENU -->
<section class="featured-menu section dark-section">
    <div class="section-head">
        <p class="section-tag light">Our Specialties</p>
        <h2>Dishes That <em>Define Us</em></h2>
    </div>
    <div class="menu-grid">
        <?php
        $is_featured = 1;
        $stmt = $conn->prepare("SELECT * FROM menu_items WHERE is_featured = ? LIMIT 4");
        $stmt->bind_param("i", $is_featured);
        $stmt->execute();
        $res = $stmt->get_result();
        
        while ($item = $res->fetch_assoc()): ?>
            <div class="menu-card">
                <div class="menu-card-img">
                    <img src="<?= htmlspecialchars($item['image_path'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>">
                    <span class="menu-tag">Signature</span>
                </div>
                <div class="menu-card-body">
                    <h3><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8') ?></p>
                    <div class="menu-card-footer">
                        <span class="price"><?= htmlspecialchars($item['price'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>
            </div>
        <?php endwhile; 
        $stmt->close();
        ?>
        <?php if ($res->num_rows == 0): ?>
            <p style="grid-column: 1/-1; text-align: center; color: var(--muted);">No featured dishes set.</p>
        <?php endif; ?>
    </div>
    <div class="center-btn">
        <a href="menu.php" class="btn-outline-light">View Full Menu</a>
    </div>
</section>

<!-- GALLERY -->
<section class="gallery-section section">
    <div class="section-head">
        <p class="section-tag">Gallery</p>
        <h2>A Feast for the <em>Eyes</em></h2>
    </div>
    <div class="gallery-grid">
        <img src="assets/img/dishes/karahi.png" alt="Saffron Lamb Karahi" class="gallery-tall">
        <img src="assets/img/dishes/biryani.png" alt="Zafran Biryani">
        <img src="assets/img/dishes/grill.png" alt="Mixed Grill Platter">
        <img src="assets/img/dishes/kheer.png" alt="Zafrani Kheer">
        <img src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=600&q=80" alt="Gourmet Dish">
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials section dark-section">
    <div class="section-head">
        <p class="section-tag light">Testimonials</p>
        <h2>What Our Guests <em>Say</em></h2>
    </div>
    <div class="reviews-grid">
        <?php
        $reviews = [
            ['name' => 'Sana Malik', 'city' => 'Lahore', 'text' => 'Absolutely incredible experience. The Lamb Karahi was the best I\'ve ever had. The ambiance is stunning and the service is impeccable.', 'stars' => 5],
            ['name' => 'Ahmed Raza', 'city' => 'Islamabad', 'text' => 'Drove 3 hours from Islamabad and it was 100% worth it. The biryani is something else — rich, aromatic, and perfectly balanced.', 'stars' => 5],
            ['name' => 'Maria Khan', 'city' => 'Karachi', 'text' => 'Zafran has redefined fine dining in Pakistan. Every detail, from the plating to the service, screams perfection.', 'stars' => 5],
        ];
        foreach ($reviews as $r): ?>
            <div class="review-card">
                <div class="stars">
                    <?= str_repeat('★', $r['stars']) ?>
                </div>
                <p class="review-text">"
                    <?= htmlspecialchars($r['text'], ENT_QUOTES, 'UTF-8') ?>"
                </p>
                <div class="reviewer">
                    <div class="reviewer-avatar">
                        <?= htmlspecialchars(strtoupper(substr($r['name'], 0, 1)), ENT_QUOTES, 'UTF-8') ?>
                    </div>
                    <div>
                        <strong>
                            <?= htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8') ?>
                        </strong>
                        <span>
                            <?= htmlspecialchars($r['city'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- RESERVATION CTA -->
<section class="cta-section">
    <div class="cta-bg">
        <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?w=1600&q=80" alt="Restaurant">
        <div class="cta-overlay"></div>
    </div>
    <div class="cta-content">
        <p class="section-tag light">Book Your Experience</p>
        <h2>Ready for an <em>Unforgettable</em><br>Evening?</h2>
        <p>Reserve your table today and let us craft a dining experience you'll never forget.</p>
        <a href="reservation.php" class="btn-primary">Make a Reservation</a>
    </div>
</section>

<script>
document.body.classList.add('preloader-active');
const anim = lottie.loadAnimation({
  container: document.getElementById('lottie-cooking'),
  renderer: 'svg',
  loop: false,
  autoplay: true,
  path: 'assets/animations/cooking.json'
});

anim.addEventListener('complete', function() {
    const preloader = document.getElementById('preloader');
    preloader.classList.add('fade-out');
    document.body.classList.remove('preloader-active');
});

// Fallback: Force hide preloader after 4 seconds just in case
setTimeout(() => {
    const preloader = document.getElementById('preloader');
    if (preloader && !preloader.classList.contains('fade-out')) {
        preloader.classList.add('fade-out');
        document.body.classList.remove('preloader-active');
    }
}, 4000);
</script>

<?php include 'includes/footer.php'; ?>