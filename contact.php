<?php
require_once __DIR__ . '/salon-settings.php';
require_once __DIR__ . '/page_helpers.php';
pageStart('Contact Us', 'Contact');
?>
<main class="content-page contact-page">
    <section class="services-hero contact-page-hero">
        <div class="services-hero-shade"></div>
        <div class="services-hero-copy">
            <p class="eyebrow">SALON PROJECT</p>
            <h1>Get in Touch</h1>
            <p>We'd love to hear from you!</p>
        </div>
    </section>

    <section class="contact-layout contact-main-layout">
        <div class="contact-details">
            <p class="eyebrow">CONTACT INFORMATION</p>
            <h2>We’re here to help.</h2>
            <p class="contact-intro">Have a question about our services or want to plan your visit? Reach out using the details below.</p>
            <div class="contact-detail"><span aria-hidden="true">✂</span><div><strong>Salon Name</strong><p><?= htmlspecialchars(salonSetting('name'), ENT_QUOTES, 'UTF-8') ?></p></div></div>
            <div class="contact-detail"><span aria-hidden="true">⌖</span><div><strong>Visit Us</strong><p><?= htmlspecialchars(salonSetting('address'), ENT_QUOTES, 'UTF-8') ?></p></div></div>
            <div class="contact-detail"><span aria-hidden="true">☎</span><div><strong>Call Us</strong><p><a href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', salonSetting('phone')), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(salonSetting('phone'), ENT_QUOTES, 'UTF-8') ?></a></p></div></div>
            <div class="contact-detail"><span aria-hidden="true">✉</span><div><strong>Email Us</strong><p><a href="mailto:<?= htmlspecialchars(salonSetting('email'), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(salonSetting('email'), ENT_QUOTES, 'UTF-8') ?></a></p><p><a href="https://www.facebook.com/SalonProjectValenzuela/" target="_blank" rel="noopener"><?= htmlspecialchars(salonSetting('name'), ENT_QUOTES, 'UTF-8') ?> on Facebook</a></p></div></div>
            <div class="contact-detail"><span aria-hidden="true">◷</span><div><strong>Business Hours</strong><p><?= htmlspecialchars(salonSetting('opening'), ENT_QUOTES, 'UTF-8') ?> to <?= htmlspecialchars(salonSetting('closing'), ENT_QUOTES, 'UTF-8') ?></p></div></div>
        </div>

        <section class="form-card contact-form-card">
            <h2>Send us a message</h2>
            <p class="contact-form-intro">Fill out the form and continue through your device’s messaging app.</p>
            <form id="contact-form">
                <label for="contact-last-name">Last Name</label>
                <input id="contact-last-name" name="last_name" type="text" placeholder="e.g., Dela Cruz" autocomplete="family-name" required>
                <label for="contact-first-name">First Name</label>
                <input id="contact-first-name" name="first_name" type="text" placeholder="e.g., Maria" autocomplete="given-name" required>
                <label for="contact-mi">M.I. (Optional)</label>
                <input id="contact-mi" name="mi" type="text" placeholder="e.g., S." maxlength="10" autocomplete="additional-name">
                <label for="contact-email">Email Address (Optional)</label>
                <input id="contact-email" name="email" type="email" placeholder="e.g., maria@example.com" autocomplete="email">
                <label for="contact-phone">Phone Number</label>
                <input id="contact-phone" name="phone" type="tel" placeholder="e.g., 0917-123-4567" autocomplete="tel" required>
                <label for="contact-message">Message</label>
                <textarea id="contact-message" name="message" rows="4" placeholder="e.g., I’d like to ask about hair coloring services." required></textarea>
                <button class="button button-pink" type="submit">Send Message</button>
                <p class="form-note">This form opens your device’s SMS app; it does not save messages to a database. Email is optional.</p>
            </form>
        </section>
    </section>

    <section class="contact-map-section">
        <div class="contact-map-heading"><p class="eyebrow">FIND US</p><h2>Visit Salon Project</h2><p>Open the map for directions to the salon.</p></div>
        <div class="contact-map-frame"><iframe title="Map showing Salon Project in Valenzuela" src="https://www.google.com/maps?output=embed&amp;q=14.6852684%2C120.976389&amp;center=14.6852684%2C120.976389&amp;z=17" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
        <a class="map-open-link" href="https://maps.app.goo.gl/bYAE4L8HwN1f7kMz8" target="_blank" rel="noopener">Open in Google Maps ↗</a>
    </section>
</main>
<script>
(function () {
    const form = document.getElementById('contact-form');
    if (!form) return;
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        const lastName = document.getElementById('contact-last-name').value.trim();
        const firstName = document.getElementById('contact-first-name').value.trim();
        const mi = document.getElementById('contact-mi').value.trim();
        const email = document.getElementById('contact-email').value.trim();
        const phone = document.getElementById('contact-phone').value.trim();
        const message = document.getElementById('contact-message').value.trim();
        const fullName = [firstName, mi, lastName].filter(Boolean).join(' ');
        const body = 'Hello, my name is ' + fullName + '. Phone: ' + phone + (email ? '. Email: ' + email : '') + '. Message: ' + message;
        window.location.href = 'sms:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', salonSetting('phone')), ENT_QUOTES, 'UTF-8') ?>?body=' + encodeURIComponent(body);
    });
})();
</script>
<?php salonFooter(); ?>
