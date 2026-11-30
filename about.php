<?php
require_once __DIR__ . '/page_helpers.php';
pageStart('About Us', 'About Us');
?>
<main class="content-page about-page">
    <section class="services-hero about-page-hero">
        <div class="services-hero-shade"></div>
        <div class="services-hero-copy">
            <p class="eyebrow">SALON PROJECT</p>
            <h1>About Us</h1>
            <p>More than just a salon, we're a team that cares.</p>
        </div>
    </section>

    <section class="about-layout about-intro" id="team">
        <div class="about-image-wrap"><img src="salon_interior.png" alt="Salon Project interior" loading="lazy"></div>
        <div class="about-intro-copy">
            <p class="eyebrow">WELCOME TO SALON PROJECT</p>
            <h2>Beauty. Confidence. You.</h2>
            <p>Step into a world of beauty, confidence, and self-care at Salon Project. We are dedicated to providing quality beauty services in a relaxing and welcoming environment where every client feels comfortable, valued, and pampered. Our goal is to help you look and feel your best through personalized services that match your style and needs.</p>
            <p>Whether you’re ready for a fresh new look or simply want to enjoy some well-deserved me-time, we’re here to make every visit enjoyable and satisfying. At Salon Project, your beauty and confidence are always our priority. Come visit us, treat yourself, and leave feeling refreshed, beautiful, and ready to shine!</p>
            <a class="button button-pink" href="services.php">Explore Our Services</a>
        </div>
    </section>

    <section class="about-values-section" aria-label="What matters to us">
        <div class="about-section-heading"><p class="eyebrow">THE SALON PROJECT EXPERIENCE</p><h2>What Matters to Us</h2></div>
        <div class="about-values">
            <article><span aria-hidden="true">♧</span><h3>Experienced Team</h3><p>Care and attention throughout your salon visit.</p></article>
            <article><span aria-hidden="true">✧</span><h3>Quality Products</h3><p>Products selected to support your beauty service.</p></article>
            <article><span aria-hidden="true">♡</span><h3>Clean &amp; Comfortable</h3><p>A welcoming space where you can relax and unwind.</p></article>
        </div>
    </section>

    <section class="about-philosophy">
        <div class="about-philosophy-copy"><p class="eyebrow">OUR PHILOSOPHY</p><h2>Beauty is not just about how you look, but how you feel.</h2><p>— Salon Project</p></div>
        <div class="about-philosophy-image"><img src="image2.jpg" alt="A quiet, inviting corner inside the salon" loading="lazy"></div>
    </section>

    <section class="services-contact about-bottom-cta"><div><p class="eyebrow">A LITTLE TIME FOR YOU</p><h2>Ready for your next salon visit?</h2><p>Explore our services or contact us to ask about availability.</p></div><a class="button button-pink" href="booking.php">Book an Appointment</a></section>
</main>
<?php salonFooter(); ?>
