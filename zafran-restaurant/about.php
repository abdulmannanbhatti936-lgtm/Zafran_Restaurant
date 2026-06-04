<?php include 'includes/header.php'; ?>

<div class="page-hero">
    <h1>Our <em>Story</em></h1>
    <p>A journey of flavour, passion & tradition</p>
</div>

<section class="about-full section">
    <div class="about-split">
        <div class="about-img-wrap">
            <img src="https://images.unsplash.com/photo-1600565193348-f74bd3c7ccdf?w=800&q=80" alt="Chef">
        </div>
        <div class="about-story">
            <p class="section-tag">Who We Are</p>
            <h2>Born From a <em>Passion</em> for Authentic Taste</h2>
            <p>Zafran was founded in 2018 by Chef Usman Qureshi, a culinary artist trained in Lahore, Istanbul and
                London. His vision was simple — to honour Pakistan's incredibly diverse food heritage while presenting
                it in a setting worthy of its grandeur.</p>
            <p>Every recipe at Zafran has a story. Our Nihari has been slow-cooked the same way for three generations.
                Our Biryani uses hand-selected basmati aged for two years. We never rush flavour.</p>
        </div>
    </div>

    <div class="values-grid section">
        <?php
        $values = [
            ['img' => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=400&q=80', 'title' => 'Fresh Ingredients', 'desc' => 'We source locally every morning. No frozen shortcuts.'],
            ['img' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=400&q=80', 'title' => 'Open Kitchen', 'desc' => 'You can see your food being made. Nothing to hide.'],
            ['img' => 'assets/images/values/hospitality.png', 'title' => 'Genuine Hospitality', 'desc' => 'Every guest is family. We mean it.'],
            ['img' => 'https://images.unsplash.com/photo-1589182373726-e4f658ab50f0?w=400&q=80', 'title' => 'Award Winning', 'desc' => 'Best Restaurant Lahore — Food Awards Pakistan 2023'],
        ];
        foreach ($values as $v): ?>
            <div class="value-card">
                <div class="value-icon">
                    <img src="<?= $v['img'] ?>" alt="<?= $v['title'] ?>">
                </div>
                <h3><?= $v['title'] ?></h3>
                <p><?= $v['desc'] ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>