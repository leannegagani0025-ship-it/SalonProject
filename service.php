<?php
require_once __DIR__ . '/services-data.php';
$id = $_GET['id'] ?? '';
$service = salonServiceById($id, $salonServices);
if (!$service) { http_response_code(404); }
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title><?php echo $service ? htmlspecialchars($service['name']) : 'Service Not Found'; ?> | Salon Project</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="style.css"><link rel="stylesheet" href="services.css"></head><body>
<?php salonHeader('Services'); ?>
<?php if (!$service): ?><main class="not-found"><h1>Service not found</h1><p>Please return to the services page to choose a service.</p><a class="button button-pink" href="services.php">Back to Services</a></main><?php else: ?>
<div class="breadcrumbs"><a href="index.php">Home</a><span>/</span><a href="services.php">Services</a><span>/</span><span class="crumb-current"><?php echo htmlspecialchars($service['name']); ?></span></div>
<main class="detail-page"><section class="detail-main"><div class="detail-left"><img class="detail-image" src="<?php echo htmlspecialchars($service['image']); ?>" alt="<?php echo htmlspecialchars($service['name']); ?>"><aside class="before-visit"><span class="tip-icon">♧</span><div><h2>Before Your Visit</h2><p><?php echo htmlspecialchars($service['note']); ?></p></div></aside></div><div class="detail-copy"><span class="service-pill"><?php echo htmlspecialchars($service['category']); ?></span><h1><?php echo htmlspecialchars($service['name']); ?></h1><p class="detail-description"><?php echo htmlspecialchars($service['description']); ?></p><p class="detail-price"><?php echo htmlspecialchars($service['price']); ?></p>
<?php if (count($service['prices']) > 1 || (count($service['prices']) === 1 && array_key_first($service['prices']) !== 'All')): ?><div class="price-breakdown"><h2>Price by Hair Length</h2><div class="price-list"><?php foreach ($service['prices'] as $length => $price): ?><div><span><?php echo htmlspecialchars($length); ?></span><strong><?php echo htmlspecialchars($price); ?></strong></div><?php endforeach; ?></div></div><?php endif; ?>
<a class="button button-pink detail-book" href="booking.php">▣ &nbsp; Book an Appointment</a><div class="included"><h2>What’s Included</h2><ul><?php foreach ($service['includes'] as $item): ?><li><?php echo htmlspecialchars($item); ?></li><?php endforeach; ?></ul></div><a class="back-to-services" href="services.php">← &nbsp; Back to Services</a></div></section></main>
<?php endif; ?>
<?php salonFooter(); ?>
</body></html>
