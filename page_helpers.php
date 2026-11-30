<?php
require_once __DIR__ . '/services-data.php';
function pageIntro($eyebrow, $title, $description) { ?>
<section class="simple-hero"><p class="eyebrow"><?php echo htmlspecialchars($eyebrow); ?></p><h1><?php echo htmlspecialchars($title); ?></h1><p><?php echo htmlspecialchars($description); ?></p></section>
<?php }
function pageStart($title, $active = '') { ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><link rel="icon" type="image/png" href="<?php echo $base ?? ''; ?>favicon.png"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title><?php echo htmlspecialchars($title); ?> | Salon Project</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="style.css"><link rel="stylesheet" href="services.css"><link rel="stylesheet" href="pages.css"><link rel="stylesheet" href="about-contact.css"><?php if ($active === 'Dashboard'): ?><link rel="stylesheet" href="dashboard.css"><?php endif; ?></head><body><?php salonHeader($active); ?>
<?php }
?>