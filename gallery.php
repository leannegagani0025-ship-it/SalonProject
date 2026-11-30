<?php
require_once __DIR__ . '/services-data.php';
$categories = ['All', 'Hair', 'Nails', 'Skin & Body', 'Videos'];
$activeCategory = $_GET['category'] ?? 'All';
if (!in_array($activeCategory, $categories, true)) $activeCategory = 'All';

$galleryItems = [
    ['title' => 'Soft Waves', 'category' => 'Hair', 'image' => 'balayage_fashion_color.jpg'],
    ['title' => 'Rose Brown Hair', 'category' => 'Hair', 'image' => 'color_labor.png'],
    ['title' => 'Hair Color Transformation', 'category' => 'Hair', 'image' => 'labor_color.jpg'],
    ['title' => 'Nail Art', 'category' => 'Nails', 'image' => 'polygel_extension.jpg'],
    ['title' => 'Salon Interior', 'category' => 'Skin & Body', 'image' => 'https://images.unsplash.com/photo-1600948836101-f9ffda59d250?auto=format&fit=crop&w=900&q=85'],
    ['title' => 'Classic Manicure', 'category' => 'Nails', 'image' => 'classic_manicure.jpg'],
    ['title' => 'Gel Polish', 'category' => 'Nails', 'image' => 'manicure_gel_polish.jpg'],
    ['title' => 'Nail Design', 'category' => 'Nails', 'image' => 'pedicure_gel_polish.jpg'],
];
$visibleGalleryItems = array_values(array_filter($galleryItems, function ($item) use ($activeCategory) {
    return $activeCategory === 'All' || $activeCategory === 'Videos' || $item['category'] === $activeCategory;
}));
$videos = [
    ['title' => 'Hair Coloring Process', 'meta' => 'Salon video • Hair', 'image' => 'hair_and_makup.png'],
    ['title' => 'Keratin Treatment', 'meta' => 'Salon video • Hair', 'image' => 'color_labor.png'],
    ['title' => 'Nail Art Design', 'meta' => 'Salon video • Nails', 'image' => 'polygel_extension.jpg'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Gallery | Salon Project</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="services.css">
    <link rel="stylesheet" href="gallery.css">
</head>
<body>
<?php salonHeader('Gallery'); ?>
<main class="gallery-page">
    <section class="gallery-hero">
        <div class="gallery-hero-shade"></div>
        <div class="gallery-hero-copy"><h1>Our Gallery</h1><p>See the beauty we create, one client at a time.</p></div>
    </section>

    <nav class="gallery-tabs" aria-label="Filter gallery">
        <?php foreach ($categories as $category): ?>
            <a class="gallery-tab <?php echo $activeCategory === $category ? 'selected' : ''; ?>" href="gallery.php?category=<?php echo rawurlencode($category); ?><?php echo $category === 'Videos' ? '#videos' : '#photos'; ?>"><?php echo htmlspecialchars($category); ?></a>
        <?php endforeach; ?>
    </nav>

    <?php if ($activeCategory !== 'Videos'): ?>
    <section class="gallery-photo-section" id="photos" aria-label="Salon photo gallery">
        <div class="gallery-photo-grid">
            <?php foreach ($visibleGalleryItems as $item): ?>
                <a class="gallery-photo" href="<?php echo htmlspecialchars($item['image']); ?>" target="_blank" rel="noopener" aria-label="View photo: <?php echo htmlspecialchars($item['title']); ?>">
                    <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" loading="lazy">
                    <span class="gallery-photo-caption"><?php echo htmlspecialchars($item['title']); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($activeCategory === 'All' || $activeCategory === 'Videos'): ?>
    <section class="gallery-video-section" id="videos">
        <div class="gallery-video-hero">
            <div class="gallery-hero-shade"></div>
            <div class="gallery-hero-copy"><h2>Our Videos</h2><p>Watch our latest tutorials, transformations, and services.</p></div>
        </div>
        <div class="video-grid">
            <?php foreach ($videos as $video): ?>
                <article class="video-card">
                    <a class="video-thumbnail" href="services.php" aria-label="Explore services related to <?php echo htmlspecialchars($video['title']); ?>">
                        <img src="<?php echo htmlspecialchars($video['image']); ?>" alt="<?php echo htmlspecialchars($video['title']); ?>" loading="lazy">
                        <span class="video-play" aria-hidden="true">▶</span>
                    </a>
                    <div class="video-info"><h3><?php echo htmlspecialchars($video['title']); ?></h3><p><?php echo htmlspecialchars($video['meta']); ?></p></div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <section class="gallery-bottom-cta"><div><h2>Inspired by a look?</h2><p>Explore our services and find the right treatment for you.</p></div><a class="button button-pink" href="services.php">Explore Services</a></section>
</main>
<?php salonFooter(); ?>
</body>
</html>
