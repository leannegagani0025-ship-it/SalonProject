<?php
require_once __DIR__ . '/services-data.php';
$categories = ['All', 'Hair', 'Nails', 'Skin & Body', 'Beauty', 'For Men'];
$activeCategory = $_GET['category'] ?? 'All';
if (!in_array($activeCategory, $categories, true)) $activeCategory = 'All';
$visibleServices = array_values(array_filter($salonServices, function($service) use ($activeCategory) {
    if ($activeCategory === 'All') return true;
    if ($activeCategory === 'For Men') return $service['forMen'];
    return $service['category'] === $activeCategory;
}));
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><link rel="icon" type="image/png" href="favicon.png"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Our Services | Salon Project</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="style.css"><link rel="stylesheet" href="services.css"></head><body>
<?php salonHeader('Services'); ?>
<main class="services-page">
<section class="services-hero"><div class="services-hero-shade"></div><div class="services-hero-copy"><p class="eyebrow">SALON PROJECT</p><h1>Our Services</h1><p>Professional care for your hair, nails, and more.</p></div></section>
<nav class="category-tabs" aria-label="Filter services">
<?php foreach ($categories as $category): ?><a class="category-tab <?php echo $activeCategory === $category ? 'selected' : ''; ?>" href="services.php?category=<?php echo rawurlencode($category); ?>"><?php echo htmlspecialchars($category); ?></a><?php endforeach; ?>
</nav>
<section class="all-services-grid" aria-label="Salon services">
<?php foreach ($visibleServices as $service): ?><article class="catalog-card"><a class="catalog-image" href="service.php?id=<?php echo rawurlencode($service['id']); ?>"><img src="<?php echo htmlspecialchars($service['image']); ?>" alt="<?php echo htmlspecialchars($service['name']); ?>" loading="lazy"></a><div class="catalog-info"><p class="catalog-category"><?php echo htmlspecialchars($service['category']); ?></p><h2><?php echo htmlspecialchars($service['name']); ?></h2><p class="catalog-price"><?php echo htmlspecialchars($service['price']); ?></p><p class="catalog-description"><?php echo htmlspecialchars($service['description']); ?></p><a class="learn-more" href="service.php?id=<?php echo rawurlencode($service['id']); ?>">Learn More <span>→</span></a></div></article><?php endforeach; ?>
</section>
<?php if (!$visibleServices): ?><p class="no-services">No services found in this category.</p><?php endif; ?>
<section class="services-contact"><div><p class="eyebrow">NEED HELP CHOOSING?</p><h2>Let’s find the right service for you.</h2><p>Contact the salon to ask questions or arrange your visit.</p></div><a class="button button-pink" href="booking.php">Book an Appointment</a></section>
</main>
<?php salonFooter(); ?>
</body></html>
