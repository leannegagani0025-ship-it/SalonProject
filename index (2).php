<?php
require_once __DIR__ . '/salon-settings.php';
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
$customer = $_SESSION['sp_user'] ?? (!empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'customer' ? ['email' => $_SESSION['email'] ?? ''] : null);
// Salon Project homepage recreation
// This is a front-end template. Booking, login, and admin functions can be connected later.
$services = [
    ["Hair Color (Roots)", "₱800", "hair_color_roots.jpg", "hair-color-roots"],
    ["Keratin (Luxliss)", "From ₱1,500", "keratin_luxliss.png", "keratin-luxliss"],
    ["Hair Rebond", "From ₱2,000", "hair_rebond.png", "hair-rebond"],
    ["Classic Manicure", "₱120", "classic_manicure.jpg", "classic-manicure"],
    ["Regular Foot Spa", "₱250", "regular_foot_spa.png", "regular-foot-spa"],
];

$gallery = [
    ["Hair Color Process", "labor_color.jpg"],
    ["Hair Color Result", "color_labor.png"],
    ["Make Up", "makeup.png"],
    ["Nail Extension", "polygel_extension.jpg"],
    ["Hair and Make Up", "hair_and_makup.png"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><link rel="icon" type="image/png" href="favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salon Project | Beauty. Confidence. You.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <a class="brand brand-logo" href="index.php" aria-label="Salon Project home">
        <img src="salon-project-logo.png" alt="Salon Project">
    </a>
    <button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
    <nav class="nav-links" id="navigation">
        <a href="index.php">Home</a>
        <a href="services.php">Services</a>
        <a href="gallery.php">Gallery</a>
        <a href="about.php">About Us</a>
        <a href="contact.php">Contact</a>
        <?php if ($customer): ?><a href="dashboard.php">My Dashboard</a><?php else: ?><a href="login.php">Log In</a><?php endif; ?>
        <a class="nav-cta" href="booking.php">Book an Appointment</a>
        <a class="social-icon" href="https://www.facebook.com/SalonProjectValenzuela/" target="_blank" rel="noopener" aria-label="Facebook">f</a>
        <a class="social-icon instagram" href="#contact" aria-label="Instagram">◎</a>
    </nav>
</header>

<main>
    <section class="hero" id="home">
        <div class="hero-shade"></div>
        <div class="hero-content">
            <p class="eyebrow">SALON PROJECT</p>
            <h1>Look Good<br>Feel Confident</h1>
            <p class="hero-categories">Hair <span>•</span> Nails <span>•</span> Skin <span>•</span> More</p>
            <p class="hero-copy">Salon Project offers professional beauty services<br class="desktop-only"> for both men and women. Enhance your natural beauty<br class="desktop-only"> with our expert team and high-quality care.</p>
            <div class="hero-actions">
                <a class="button button-pink" href="booking.php">Book an Appointment</a>
                <a class="button button-outline" href="services.php">Explore Services</a>
            </div>
        </div>
    </section>

    <section class="benefits" aria-label="Why choose Salon Project">
        <div class="benefit">
            <span class="benefit-icon">♙</span>
            <p>For Men &amp; Women</p>
        </div>
        <div class="benefit">
            <span class="benefit-icon">✂</span>
            <p>Hair Styling</p>
        </div>
        <div class="benefit">
            <span class="benefit-icon">✧</span>
            <p>Manicure</p>
        </div>
        <div class="benefit">
            <span class="benefit-icon">❀</span>
            <p>Pedicure</p>
        </div>
    </section>

    <section class="section services-section" id="services">
        <div class="section-heading">
            <div>
                <h2>Our Popular Services</h2>
                <p>Discover our most requested services.</p>
            </div>
            <a class="text-link" href="services.php">View All Services <span>→</span></a>
        </div>
        <div class="service-grid">
            <?php foreach ($services as $service): ?>
                <article class="service-card">
                    <a href="service.php?id=<?= rawurlencode($service[3]) ?>"><img src="<?= htmlspecialchars($service[2]) ?>" alt="<?= htmlspecialchars($service[0]) ?>" loading="lazy"></a>
                    <div class="service-info">
                        <h3><?= htmlspecialchars($service[0]) ?></h3>
                        <p><?= htmlspecialchars($service[1]) ?></p>
                        <a class="home-learn-more" href="service.php?id=<?= rawurlencode($service[3]) ?>">Learn More →</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="promo section" id="about">
        <img class="promo-image" src="salon_interior.png" alt="Bright and comfortable salon interior" loading="lazy">
        <div class="promo-copy">
            <p class="eyebrow dark-eyebrow">A LITTLE TIME FOR YOU</p>
            <h2>Your Beauty<br>Our Priority</h2>
            <p>At Salon Project, we believe that self-care<br class="desktop-only"> is not a luxury, it's a lifestyle.</p>
            <a class="button button-dark" href="booking.php">Book Now</a>
        </div>
    </section>

    <section class="section gallery-section" id="gallery">
        <div class="section-heading">
            <div>
                <h2>Latest from Our Salon</h2>
                <p>Check out our latest transformations and updates.</p>
            </div>
            <a class="text-link" href="gallery.php">View All <span>→</span></a>
        </div>
        <div class="gallery-grid">
            <?php foreach ($gallery as $index => $item): ?>
                <a class="gallery-card" href="gallery.php" aria-label="<?= htmlspecialchars($item[0]) ?>">
                    <img src="<?= htmlspecialchars($item[1]) ?>" alt="<?= htmlspecialchars($item[0]) ?>" loading="lazy">
                    <?php if ($index === 0): ?><span class="image-label">Before <b>→</b> After</span><?php endif; ?>
                    <?php if ($index === 4): ?><span class="play-button" aria-hidden="true">▶</span><?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="appointment-strip" id="appointment">
        <div>
            <p class="eyebrow">READY FOR A REFRESH?</p>
            <h2>Let’s make you feel your best.</h2>
            <p>Contact us to ask about services, prices, or booking availability.</p>
        </div>
        <a class="button button-pink" href="booking.php">Book an Appointment</a>
    </section>
</main>

<footer class="site-footer" id="contact">
    <div class="footer-main">
        <div class="footer-brand">
            <a class="brand brand-light brand-logo" href="index.php">
                <img src="salon_project_logo3.png" alt="Salon Project">
            </a>
            <p>Beauty. Confidence. You.</p>
            <div class="footer-socials">
                <a href="https://www.facebook.com/SalonProjectValenzuela/" target="_blank" rel="noopener" aria-label="Visit Salon Project on Facebook" title="Facebook"><span class="footer-facebook-mark" aria-hidden="true">f</span></a>
                <a href="contact.php" aria-label="Contact Salon Project" title="Contact us"><span aria-hidden="true">✉</span></a>
            </div>
        </div>
        <div class="footer-column">
            <h3>Quick Links</h3>
            <a href="index.php">Home</a>
            <a href="services.php">Services</a>
            <a href="gallery.php">Gallery</a>
            <a href="about.php">About Us</a>
            <a href="contact.php">Contact</a>
            <a href="login.php">Log In</a>
        </div>
        <div class="footer-column contact-column">
            <h3>Contact Us</h3>
            <p><span>☎</span> <a href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', salonSetting('phone')), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(salonSetting('phone'), ENT_QUOTES, 'UTF-8') ?></a></p>
            <p><span>⌖</span> <?= htmlspecialchars(salonSetting('address'), ENT_QUOTES, 'UTF-8') ?></p>
            <p><span>✉</span> <a href="https://www.facebook.com/SalonProjectValenzuela/" target="_blank" rel="noopener">Message us on Facebook</a></p>
            <p><span>◷</span> <?= htmlspecialchars(salonSetting('opening'), ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars(salonSetting('closing'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div class="footer-action">
            <a class="button button-pink" href="booking.php">Book an Appointment</a>
        </div>
    </div>
    <p class="image-disclaimer">Image note: Some images on this website are illustrative stock photos or have been enhanced with AI for presentation. They may not show actual Salon Project clients or exact service results. Photos of the salon’s own work are used with permission; actual results may vary.</p>
    <div class="footer-bottom">© 2026 <?= htmlspecialchars(salonSetting('name'), ENT_QUOTES, 'UTF-8') ?>. All rights reserved.</div>
</footer>
<script>
const menuButton = document.querySelector('.menu-toggle');
const navigation = document.querySelector('.nav-links');
menuButton.addEventListener('click', () => {
    const isOpen = navigation.classList.toggle('is-open');
    menuButton.setAttribute('aria-expanded', String(isOpen));
});
</script>
</body>
</html>
