<?php
require_once __DIR__ . '/salon-settings.php';
?>
<?php
$salonServices = [
    [
        'id' => "regular-hair-cut",
        'name' => "Regular Haircut (Men & Women)",
        'category' => "Hair",
        'price' => "₱200",
        'description' => "A professional cut tailored to your face shape and lifestyle. Keeps your hair neat, fresh, and easy to manage.",
        'image' => "haircut_styling.png",
        'includes' => ["Haircut consultation", "Haircut service", "Basic styling"],
        'note' => "Please let the stylist know your preferred haircut before the service begins.",
        'forMen' => true,
        'prices' => ["All" => "₱200"],
    ],
    [
        'id' => "shampoo-blow-dry",
        'name' => "Shampoo Blow Dry",
        'category' => "Hair",
        'price' => "₱250",
        'description' => "A relaxing shampoo cleanse followed by a smooth, voluminous blow-dry. Leaves your hair fresh, soft, and styled for the day.",
        'image' => "shampoo_blow_dry.jpg",
        'includes' => ["Hair wash", "Blow-dry styling", "Finishing touches"],
        'note' => "Come with any styling preferences or reference photos.",
        'forMen' => false,
        'prices' => ["All" => "₱250"],
    ],
    [
        'id' => "hair-setting-iron",
        'name' => "Hair Setting Iron",
        'category' => "Hair",
        'price' => "₱350",
        'description' => "Style your hair with curls, waves, or straight looks using a setting iron. Perfect for events or to give your hair extra bounce and shape.",
        'image' => "hair_setting_iron.jpg",
        'includes' => ["Hair setting with iron", "Finishing style"],
        'note' => "Please tell your stylist about any heat sensitivity or hair concerns.",
        'forMen' => false,
        'prices' => ["All" => "₱350"],
    ],
    [
        'id' => "hair-treatment",
        'name' => "Hair Treatment",
        'category' => "Hair",
        'price' => "₱800",
        'description' => "Deeply nourishes and repairs dry, damaged, and frizzy hair. Restores softness, shine, and manageability from root to tip.",
        'image' => "https://images.unsplash.com/photo-1560869713-7d0a29430803?auto=format&fit=crop&w=900&q=85",
        'includes' => ["Hair and scalp consultation", "Treatment application"],
        'note' => "The listed price is for short hair only. Ask the salon to confirm pricing for other lengths.",
        'forMen' => false,
        'prices' => ["Short" => "₱800"],
    ],
    [
        'id' => "permanent-blow-dry",
        'name' => "Permanent Blow Dry",
        'category' => "Hair",
        'price' => "From ₱1,500",
        'description' => "A long-lasting blow-dry effect that keeps hair smooth and straight for weeks. Reduces frizz and cuts your daily styling time.",
        'image' => "permanent_blow_dry.png",
        'includes' => ["Hair consultation", "Permanent blow-dry service", "Aftercare guidance"],
        'note' => "Please discuss your hair history with the stylist before treatment.",
        'forMen' => false,
        'prices' => ["Short" => "₱1,500", "Medium" => "₱2,000", "Long" => "₱2,500", "X-Long" => "₱3,000"],
    ],
    [
        'id' => "keratin-luxliss",
        'name' => "Keratin (Luxliss)",
        'category' => "Hair",
        'price' => "From ₱1,500",
        'description' => "A premium keratin smoothing treatment that repairs and straightens while adding intense shine. Makes hair silkier, stronger, and frizz-free for months.",
        'image' => "keratin_luxliss.png",
        'includes' => ["Hair consultation", "Keratin treatment", "Aftercare guidance"],
        'note' => "Pricing depends on hair length. Confirm suitability with the stylist.",
        'forMen' => false,
        'prices' => ["Short" => "₱1,500", "Medium" => "₱2,000", "Long" => "₱2,500", "X-Long" => "₱3,000"],
    ],
    [
        'id' => "hair-rebond",
        'name' => "Hair Rebond",
        'category' => "Hair",
        'price' => "From ₱2,000",
        'description' => "Permanently straightens and smooths wavy or curly hair for a sleek, straight finish. Best for achieving a neat, long-lasting straight look.",
        'image' => "hair_rebond.png",
        'includes' => ["Hair consultation", "Hair rebond service", "Aftercare tips"],
        'note' => "Tell the stylist about previous chemical treatments before booking.",
        'forMen' => false,
        'prices' => ["Short" => "₱2,000", "Medium" => "₱2,500", "Long" => "₱3,000", "X-Long" => "₱3,500"],
    ],
    [
        'id' => "brazilian-blow-out",
        'name' => "Brazilian Blow Out (Acai)",
        'category' => "Hair",
        'price' => "From ₱2,000",
        'description' => "An anti-frizz smoothing treatment infused with Acai that seals and protects the hair. Leaves hair smoother, shinier, and healthier without losing natural volume.",
        'image' => "brazillian_blow_out_acai.png",
        'includes' => ["Hair consultation", "Brazilian blow-out service", "Aftercare guidance"],
        'note' => "Let your stylist know about previous color or chemical treatments.",
        'forMen' => false,
        'prices' => ["Short" => "₱2,000", "Medium" => "₱2,500", "Long" => "₱3,000", "X-Long" => "₱3,500"],
    ],
    [
        'id' => "hair-color-roots",
        'name' => "Hair Color (Roots)",
        'category' => "Hair",
        'price' => "₱800",
        'description' => "Touch-up coloring focused on the root area to cover regrowth and white hairs. Keeps your color looking even and fresh.",
        'image' => "hair_color_roots.jpg",
        'includes' => ["Color consultation", "Root coloring service", "Aftercare tips"],
        'note' => "Please mention any known sensitivities and previous color treatments.",
        'forMen' => false,
        'prices' => ["All" => "₱800"],
    ],
    [
        'id' => "hair-color-loreal",
        'name' => "Hair Color (L’Oréal)",
        'category' => "Hair",
        'price' => "From ₱1,000",
        'description' => "Full hair coloring using premium L’Oreal products for vibrant, long-lasting results. Provides rich color with added care and shine.",
        'image' => "hair_color_loreal.png",
        'includes' => ["Color consultation", "Hair coloring service", "Aftercare tips"],
        'note' => "Final shade may depend on your current hair color and hair history.",
        'forMen' => false,
        'prices' => ["Short" => "₱1,000", "Medium" => "₱1,500", "Long" => "₱2,000", "X-Long" => "₱2,500"],
    ],
    [
        'id' => "foiling-highlights",
        'name' => "Foiling Highlights",
        'category' => "Hair",
        'price' => "From ₱1,500",
        'description' => "Lightens selected strands using foils to add brightness and dimension. Creates a natural, sun-kissed, multi-dimensional look.",
        'image' => "foiling_highlights.png",
        'includes' => ["Color consultation", "Foiling highlight service", "Aftercare tips"],
        'note' => "Bring a reference photo if you have a specific highlight look in mind.",
        'forMen' => false,
        'prices' => ["Short" => "₱1,500", "Medium" => "₱2,000", "Long" => "₱2,500", "X-Long" => "₱3,000"],
    ],
    [
        'id' => "ombre-fashion-color",
        'name' => "Ombre Fashion Color",
        'category' => "Hair",
        'price' => "From ₱2,000",
        'description' => "A trendy gradient color where roots are darker, and ends are lighter with fashion shades. Gives a bold, stylish, and low-maintenance color transition.",
        'image' => "ombre_fashion_color.png",
        'includes' => ["Color consultation", "Ombre coloring service", "Aftercare tips"],
        'note' => "Color results can vary depending on your current hair color.",
        'forMen' => false,
        'prices' => ["Short" => "₱2,000", "Medium" => "₱2,500", "Long" => "₱3,000", "X-Long" => "₱3,500"],
    ],
    [
        'id' => "balayage-fashion-color",
        'name' => "Balayage Fashion Color",
        'category' => "Hair",
        'price' => "From ₱2,500",
        'description' => "Hand-painted fashion color for a soft, blended, and natural-looking gradient. Perfect for a modern, chic look with seamless color blending.",
        'image' => "balayage_fashion_color.jpg",
        'includes' => ["Color consultation", "Balayage coloring service", "Aftercare tips"],
        'note' => "Consult with the stylist about your desired shade and hair history.",
        'forMen' => false,
        'prices' => ["Short" => "₱2,500", "Medium" => "₱3,000", "Long" => "₱3,500", "X-Long" => "₱4,000"],
    ],
    [
        'id' => "classic-manicure",
        'name' => "Classic Manicure",
        'category' => "Nails",
        'price' => "₱120",
        'description' => "Complete nail care including cleaning, shaping, and regular polish. Keeps your hands neat, clean, and polished.",
        'image' => "classic_manicure.jpg",
        'includes' => ["Nail cleaning and shaping", "Cuticle care", "Classic finish"],
        'note' => "Please let the technician know about any nail concerns.",
        'forMen' => false,
        'prices' => ["All" => "₱120"],
    ],
    [
        'id' => "classic-pedicure",
        'name' => "Classic Pedicure",
        'category' => "Nails",
        'price' => "₱130",
        'description' => "Thorough cleaning, trimming, and polishing of toenails for healthy and beautiful feet. Includes scrubbing to remove dry skin.",
        'image' => "pedicure_gel_polish.jpg",
        'includes' => ["Toenail cleaning and shaping", "Basic foot and nail care", "Classic finish"],
        'note' => "Please mention any foot or nail sensitivities to the technician.",
        'forMen' => false,
        'prices' => ["All" => "₱130"],
    ],
    [
        'id' => "regular-foot-spa",
        'name' => "Regular Foot Spa",
        'category' => "Skin & Body",
        'price' => "₱250",
        'description' => "A relaxing foot soak and scrub that softens skin and relieves tired feet. Helps improve circulation and leaves feet smooth and refreshed.",
        'image' => "regular_foot_spa.png",
        'includes' => ["Foot soak", "Foot spa treatment", "Relaxing finish"],
        'note' => "Let the staff know if you have any foot sensitivities.",
        'forMen' => false,
        'prices' => ["All" => "₱250"],
    ],
    [
        'id' => "paraffin-wax",
        'name' => "Paraffin Wax",
        'category' => "Skin & Body",
        'price' => "₱250",
        'description' => "A paraffin wax treatment for a pampering self-care session.",
        'image' => "paraffin_wax.jpg",
        'includes' => ["Paraffin wax service", "Post-treatment care"],
        'note' => "Tell the staff about any skin sensitivities before the service.",
        'forMen' => false,
        'prices' => ["All" => "₱250"],
    ],
    [
        'id' => "manicure-gel-polish",
        'name' => "Manicure Gel Polish",
        'category' => "Nails",
        'price' => "₱350",
        'description' => "Manicure with long-lasting gel polish that is chip-free and high-gloss. Stays beautiful and shiny for up to 3 weeks.",
        'image' => "manicure_gel_polish.jpg",
        'includes' => ["Nail preparation", "Manicure", "Gel polish application"],
        'note' => "You may bring a color reference if you have a preferred shade.",
        'forMen' => false,
        'prices' => ["All" => "₱350"],
    ],
    [
        'id' => "pedicure-gel-polish",
        'name' => "Pedicure Gel Polish",
        'category' => "Nails",
        'price' => "₱450",
        'description' => "Pedicure with durable gel polish for a glossy, long-lasting finish on toenails. Resistant to chipping and perfect for weeks of wear.",
        'image' => "pedicure_gel_polish.jpg",
        'includes' => ["Pedicure", "Nail preparation", "Gel polish application"],
        'note' => "Please let the technician know your preferred polish color.",
        'forMen' => false,
        'prices' => ["All" => "₱450"],
    ],
    [
        'id' => "polygel-extension",
        'name' => "Polygel Extension",
        'category' => "Nails",
        'price' => "₱800",
        'description' => "Creates strong, lightweight, and natural-looking nail extensions using Polygel. Ideal for adding length and a perfect shape that lasts.",
        'image' => "polygel_extension.jpg",
        'includes' => ["Nail preparation", "Polygel extension application", "Shape and finish"],
        'note' => "Bring inspiration photos if you have a preferred nail shape or style.",
        'forMen' => false,
        'prices' => ["All" => "₱800"],
    ],
    [
        'id' => "eyebrow-shaving",
        'name' => "Eyebrow Shaving",
        'category' => "Beauty",
        'price' => "₱50",
        'description' => "A quick and precise shaping of your eyebrows using a gentle shaving technique. Gives you clean, well-defined brows instantly.",
        'image' => "eyebrow_shaving.jpg",
        'includes' => ["Eyebrow grooming", "Shape tidy-up"],
        'note' => "You can show the staff your preferred eyebrow shape.",
        'forMen' => true,
        'prices' => ["All" => "₱50"],
    ],
    [
        'id' => "eyebrow-threading",
        'name' => "Eyebrow Threading",
        'category' => "Beauty",
        'price' => "₱150",
        'description' => "Removes unwanted hair using a thin thread for precise, sharp brow lines. Provides a cleaner shape that lasts longer than shaving with less irritation.",
        'image' => "eyebrow_threading.jpg",
        'includes' => ["Brow shape consultation", "Threading service"],
        'note' => "Let the technician know if your skin is sensitive.",
        'forMen' => false,
        'prices' => ["All" => "₱150"],
    ],
    [
        'id' => "labor-color",
        'name' => "Labor (Color)",
        'category' => "Hair",
        'price' => "₱500",
        'description' => "Professional service fee for the expert application of hair color. Covers the stylist’s labor and technique to ensure even and accurate color results.",
        'image' => "labor_color.jpg",
        'includes' => ["Color application labor"],
        'note' => "The listed labor price is separate from any hair-color product price.",
        'forMen' => false,
        'prices' => ["All" => "₱500"],
    ],
    [
        'id' => "make-up",
        'name' => "Make Up",
        'category' => "Beauty",
        'price' => "₱1,000",
        'description' => "Professional makeup application tailored to your event, outfit, and skin tone. Enhances your natural features for a flawless and long-lasting look.",
        'image' => "makeup.png",
        'includes' => ["Makeup consultation", "Makeup application", "Finishing touches"],
        'note' => "Bring a reference photo or let the artist know the occasion.",
        'forMen' => false,
        'prices' => ["All" => "₱1,000"],
    ],
    [
        'id' => "hair-and-make-up",
        'name' => "Hair and Make Up",
        'category' => "Beauty",
        'price' => "₱1,500",
        'description' => "A complete package combining hairstyling and professional makeup for a fully polished look. Perfect for weddings, proms, photoshoots, and special events.",
        'image' => "hair_and_makup.png",
        'includes' => ["Hair styling", "Makeup application", "Finishing touches"],
        'note' => "Please share the event time and desired look when arranging your visit.",
        'forMen' => false,
        'prices' => ["All" => "₱1,500"],
    ],
];


// Apply services saved from the admin panel to the built-in catalogue.
// This keeps the original catalogue as a fallback while making admin edits
// visible on the public services page, service detail page, and booking form.
$salonManagedFile = __DIR__ . '/data/services.json';
$salonManagedServices = [];

if (is_file($salonManagedFile)) {
    $salonManagedDecoded = json_decode((string) file_get_contents($salonManagedFile), true);
    if (is_array($salonManagedDecoded)) {
        $salonManagedServices = $salonManagedDecoded;
    }
}

$salonManagedById = [];
foreach ($salonManagedServices as $salonManagedService) {
    if (is_array($salonManagedService) && !empty($salonManagedService['id'])) {
        $salonManagedById[(string) $salonManagedService['id']] = $salonManagedService;
    }
}

$salonMergedServices = [];
$salonBuiltInIds = [];

foreach ($salonServices as $salonBuiltInService) {
    $salonServiceId = (string) ($salonBuiltInService['id'] ?? '');
    $salonBuiltInIds[] = $salonServiceId;

    if (isset($salonManagedById[$salonServiceId])) {
        $salonOverride = $salonManagedById[$salonServiceId];

        foreach (['name', 'category', 'price', 'description', 'image'] as $salonEditableField) {
            if (array_key_exists($salonEditableField, $salonOverride)) {
                $salonBuiltInService[$salonEditableField] = $salonOverride[$salonEditableField];
            }
        }

        if (array_key_exists('active', $salonOverride)) {
            $salonBuiltInService['active'] = (bool) $salonOverride['active'];
        }

        // The admin form edits one displayed price, so keep the detail page consistent.
        if (isset($salonOverride['price']) && trim((string) $salonOverride['price']) !== '') {
            $salonBuiltInService['prices'] = ['All' => (string) $salonOverride['price']];
        }
    }

    $salonMergedServices[] = $salonBuiltInService;
}

// Append services created from the admin panel that are not in the built-in catalogue.
foreach ($salonManagedServices as $salonManagedService) {
    if (!is_array($salonManagedService)) {
        continue;
    }

    $salonServiceId = (string) ($salonManagedService['id'] ?? '');
    if ($salonServiceId === '' || in_array($salonServiceId, $salonBuiltInIds, true)) {
        continue;
    }

    $salonCustomService = [
        'id' => $salonServiceId,
        'name' => (string) ($salonManagedService['name'] ?? ''),
        'category' => (string) ($salonManagedService['category'] ?? 'Other'),
        'price' => (string) ($salonManagedService['price'] ?? ''),
        'description' => (string) ($salonManagedService['description'] ?? ''),
        'image' => (string) ($salonManagedService['image'] ?? ''),
        'includes' => is_array($salonManagedService['includes'] ?? null) ? $salonManagedService['includes'] : [],
        'note' => (string) ($salonManagedService['note'] ?? ''),
        'forMen' => (bool) ($salonManagedService['forMen'] ?? false),
        'prices' => is_array($salonManagedService['prices'] ?? null)
            ? $salonManagedService['prices']
            : ['All' => (string) ($salonManagedService['price'] ?? '')],
        'active' => (bool) ($salonManagedService['active'] ?? true),
    ];

    $salonMergedServices[] = $salonCustomService;
}

$salonServices = array_values($salonMergedServices);

function salonServiceById($id, $services) {
    foreach ($services as $service) { if ($service['id'] === $id) return $service; }
    return null;
}

function salonHeader($active = 'Services') { $base = (strpos($_SERVER['SCRIPT_NAME'] ?? '', '/admin/') !== false) ? '../' : ''; if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); } $customer = $_SESSION['sp_user'] ?? (!empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'customer' ? ['email' => $_SESSION['email'] ?? ''] : null); ?>
<header class="site-header">
    <a class="brand brand-logo" href="<?php echo $base; ?>index.php" aria-label="Salon Project home"><img src="<?php echo $base; ?>salon-project-logo.png" alt="<?php echo htmlspecialchars(salonSetting('name', 'Salon Project'), ENT_QUOTES, 'UTF-8'); ?>"></a>
    <button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
    <nav class="nav-links" id="navigation">
        <a class="<?php echo $active === 'Home' ? 'active' : ''; ?>" href="<?php echo $base; ?>index.php">Home</a>
        <a class="<?php echo $active === 'Services' ? 'active' : ''; ?>" href="<?php echo $base; ?>services.php">Services</a>
        <a class="<?php echo $active === 'Gallery' ? 'active' : ''; ?>" href="<?php echo $base; ?>gallery.php">Gallery</a>
        <a class="<?php echo $active === 'About Us' ? 'active' : ''; ?>" href="<?php echo $base; ?>about.php">About Us</a>
        <a class="<?php echo $active === 'Contact' ? 'active' : ''; ?>" href="<?php echo $base; ?>contact.php">Contact</a>
        <?php if ($customer): ?><a class="<?php echo $active === 'Dashboard' ? 'active' : ''; ?>" href="<?php echo $base; ?>dashboard.php">My Dashboard</a><?php else: ?><a href="<?php echo $base; ?>login.php">Log In</a><?php endif; ?>
        <a class="nav-cta" href="<?php echo $base; ?>booking.php">▣ &nbsp; Book an Appointment</a>
    </nav>
</header>
<?php }
function salonFooter() { $active = ''; $base = (strpos($_SERVER['SCRIPT_NAME'] ?? '', '/admin/') !== false) ? '../' : ''; ?>
<footer class="service-footer"><div class="service-footer-top"><div><a class="brand brand-light brand-logo" href="<?php echo $base; ?>index.php"><img src="<?php echo $base; ?>salon_project_logo3.png" alt="<?php echo htmlspecialchars(salonSetting('name', 'Salon Project'), ENT_QUOTES, 'UTF-8'); ?>"></a><p>Beauty. Confidence. You.</p><p><?php echo htmlspecialchars(salonSetting('phone'), ENT_QUOTES, 'UTF-8'); ?></p><p><?php echo htmlspecialchars(salonSetting('email'), ENT_QUOTES, 'UTF-8'); ?></p><p><?php echo htmlspecialchars(salonSetting('address'), ENT_QUOTES, 'UTF-8'); ?></p><p><?php echo htmlspecialchars(salonSetting('opening'), ENT_QUOTES, 'UTF-8'); ?> – <?php echo htmlspecialchars(salonSetting('closing'), ENT_QUOTES, 'UTF-8'); ?></p></div><nav><a href="<?php echo $base; ?>index.php">Home</a><a href="<?php echo $base; ?>services.php">Services</a><a href="<?php echo $base; ?>gallery.php">Gallery</a><a class="<?php echo $active === 'About Us' ? 'active' : ''; ?>" href="<?php echo $base; ?>about.php">About Us</a><a class="<?php echo $active === 'Contact' ? 'active' : ''; ?>" href="<?php echo $base; ?>contact.php">Contact</a><a href="<?php echo $base; ?>booking.php">Book Appointment</a><?php if (!empty($_SESSION['sp_user']) || (!empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'customer')): ?><a href="<?php echo $base; ?>dashboard.php">My Dashboard</a><a href="<?php echo $base; ?>logout.php">Log Out</a><?php else: ?><a href="<?php echo $base; ?>login.php">Log In</a><a href="<?php echo $base; ?>register.php">Create Account</a><?php endif; ?></nav><div class="footer-socials"><a href="https://www.facebook.com/SalonProjectValenzuela/" target="_blank" rel="noopener" aria-label="Visit Salon Project on Facebook" title="Facebook"><span class="footer-facebook-mark" aria-hidden="true">f</span></a><a href="<?php echo $base; ?>contact.php" aria-label="Contact Salon Project" title="Contact us"><span aria-hidden="true">✉</span></a></div></div><p class="image-disclaimer">Image note: Some images on this website are illustrative stock photos or have been enhanced with AI for presentation. They may not show actual Salon Project clients or exact service results. Photos of the salon’s own work are used with permission; actual results may vary.</p><p class="service-footer-bottom">© 2026 <?php echo htmlspecialchars(salonSetting('name'), ENT_QUOTES, 'UTF-8'); ?>. All rights reserved.</p></footer>
<script>const menuButton=document.querySelector('.menu-toggle');const navigation=document.querySelector('.nav-links');if(menuButton&&navigation){menuButton.addEventListener('click',()=>{const open=navigation.classList.toggle('is-open');menuButton.setAttribute('aria-expanded',String(open));});}</script>
<?php }
?>