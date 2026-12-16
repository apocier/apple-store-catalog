<?php
declare(strict_types=1);

$pageTitle = 'Apple Store | Explore the latest lineup';

$products = [
    [
        'id' => 'iphone',
        'name' => 'iPhone 16 Pro',
        'category' => 'iPhone',
        'price' => 69990.00,
        'stock' => 8,
        'image' => 'assets/iphone.webp',
        'imageAlt' => 'iPhone photographed beside a laptop',
        'description' => 'A powerful camera and a brilliant display, made for your everyday.',
    ],
    [
        'id' => 'mac',
        'name' => 'MacBook Air 13”',
        'category' => 'Mac',
        'price' => 69990.00,
        'stock' => 2,
        'image' => 'assets/macbook.webp',
        'imageAlt' => 'Close-up photo of an Apple MacBook',
        'description' => 'A light, capable laptop for everything you want to do.',
    ],
    [
        'id' => 'ipad',
        'name' => 'iPad Air 11”',
        'category' => 'iPad',
        'price' => 39990.00,
        'stock' => 0,
        'image' => 'assets/ipad.webp',
        'imageAlt' => 'iPad with a bright screen and Apple Pencil',
        'description' => 'A versatile canvas for notes, ideas, and entertainment.',
    ],
    [
        'id' => 'airpods',
        'name' => 'AirPods Pro 2',
        'category' => 'AirPods',
        'price' => 14990.00,
        'stock' => 15,
        'image' => 'assets/airpods.webp',
        'imageAlt' => 'Wireless earbuds and their charging case',
        'description' => 'Rich, detailed sound that goes wherever you do.',
    ],
    [
        'id' => 'watch',
        'name' => 'Apple Watch Series 10',
        'category' => 'Watch',
        'price' => 24990.00,
        'stock' => 5,
        'image' => 'assets/watch.webp',
        'imageAlt' => 'Minimal photo of a smartwatch with a light band',
        'description' => 'A little more insight and connection, right on your wrist.',
    ],
    [
        'id' => 'iphone-16',
        'name' => 'iPhone 16',
        'category' => 'iPhone',
        'price' => 49990.00,
        'stock' => 10,
        'image' => 'assets/accessory.webp',
        'imageAlt' => 'Close-up of the back of an iPhone',
        'description' => 'All the essentials, with a camera ready for the moment.',
    ],
];

function formatPrice(float $amount): string
{
    return '₱' . number_format($amount, 2);
}

function totalAvailableItems(array $products): int
{
    return array_sum(array_column($products, 'stock'));
}

require __DIR__ . '/header.php';
?>

<main>
    <section class="hero" aria-labelledby="hero-title">
        <div class="hero-copy">
            <p class="eyebrow">The Apple Store experience</p>
            <h1 id="hero-title">The best of Apple.<br><span>All in one place.</span></h1>
            <p class="hero-description">Discover the devices you love, thoughtfully brought together in a simple product showcase.</p>
            <a class="button button-dark" href="#catalog">Explore the lineup <span aria-hidden="true">↓</span></a>
            <p class="project-note">A student-made catalog concept. Not affiliated with Apple Inc.</p>
        </div>
        <div class="hero-photo">
            <img src="assets/macbook.webp" alt="Close-up photograph of a MacBook laptop">
        </div>
    </section>

    <section class="catalog-section" id="catalog" aria-labelledby="catalog-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Explore the lineup</p>
                <h2 id="catalog-title">Which one is for you?</h2>
            </div>
            <div class="inventory-summary">
                <span><strong><?= number_format(totalAvailableItems($products)) ?></strong> items available today</span>
            </div>
        </div>

        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <?php
                if ($product['stock'] === 0) {
                    $availability = 'Out of Stock';
                    $stockClass = 'stock-out';
                } elseif ($product['stock'] <= 5) {
                    $availability = 'Low Stock';
                    $stockClass = 'stock-low';
                } else {
                    $availability = 'In Stock';
                    $stockClass = 'stock-in';
                }
                ?>
                <article class="product-card" id="<?= htmlspecialchars($product['id'], ENT_QUOTES, 'UTF-8') ?>">
                    <div class="product-art">
                        <img
                            src="<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($product['imageAlt'], ENT_QUOTES, 'UTF-8') ?>"
                            loading="lazy"
                        >
                        <span class="stock-badge <?= $stockClass ?>">
                            <?= htmlspecialchars($availability, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>
                    <div class="product-info">
                        <p class="product-category"><?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?></p>
                        <h3><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p class="product-description"><?= htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8') ?></p>
                        <div class="product-bottom">
                            <span class="product-price"><?= formatPrice((float) $product['price']) ?></span>
                            <span class="stock-count"><?= (int) $product['stock'] ?> left</span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

</main>

<?php require __DIR__ . '/footer.php'; ?>
