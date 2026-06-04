<?php include 'includes/header.php'; ?>

<div class="page-hero">
    <h1>Our <em>Menu</em></h1>
    <p>Crafted with passion, inspired by tradition</p>
</div>

<section class="full-menu section">
    <div class="menu-tabs">
        <button class="tab-btn active" data-cat="starters">Starters</button>
        <button class="tab-btn" data-cat="mains">Main Course</button>
        <button class="tab-btn" data-cat="grills">Grills</button>
        <button class="tab-btn" data-cat="rice">Rice & Biryani</button>
        <button class="tab-btn" data-cat="desserts">Desserts</button>
        <button class="tab-btn" data-cat="drinks">Drinks</button>
    </div>

    <?php
    // Fetch all menu items from database using prepared statement
    $stmt = $conn->prepare("SELECT * FROM menu_items ORDER BY name ASC");
    $stmt->execute();
    $res = $stmt->get_result();
    
    $menu = [];
    while ($row = $res->fetch_assoc()) {
        $menu[$row['category']][] = $row;
    }
    $stmt->close();

    $categories = [
        'starters' => 'Starters',
        'mains' => 'Main Course',
        'grills' => 'Grills',
        'rice' => 'Rice & Biryani',
        'desserts' => 'Desserts',
        'drinks' => 'Drinks'
    ];

    foreach ($categories as $cat_key => $cat_name): 
        $items = $menu[$cat_key] ?? [];
    ?>
        <div class="menu-section <?= $cat_key == 'starters' ? 'active' : '' ?>" id="cat-<?= $cat_key ?>">
            <div class="menu-list">
                <?php foreach ($items as $item): ?>
                    <div class="menu-item">
                        <?php if (!empty($item['image_path'])): ?>
                            <img src="<?= htmlspecialchars($item['image_path'], ENT_QUOTES, 'UTF-8') ?>" class="menu-item-img" alt="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>">
                        <?php endif; ?>
                        <div class="menu-item-info">
                            <h3>
                                <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>
                            <p>
                                <?= htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                        </div>
                        <span class="menu-item-price">
                            <?= htmlspecialchars($item['price'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($items)): ?>
                    <p style="grid-column: 1/-1; text-align: center; color: var(--muted); padding: 3rem;">No items found in this category.</p>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>

<?php include 'includes/footer.php'; ?>