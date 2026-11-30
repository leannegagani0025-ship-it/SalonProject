<?php
require_once __DIR__ . '/customer_helpers.php';
sp_require_login();
$user = sp_current_user();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'profile') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    if ($name === '' || mb_strlen($name) > 201) {
        $error = 'Please enter a valid name.';
    } elseif (mb_strlen($phone) > 40) {
        $error = 'Please enter a shorter phone number.';
    } elseif (sp_update_profile($name, $phone)) {
        sp_notice('Your profile has been updated.');
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Could not save your profile. Please try again.';
    }
}
$user = sp_current_user();
$bookings = sp_user_bookings();
usort($bookings, function($a,$b){ return strcmp(($b['created_at'] ?? ''),($a['created_at'] ?? '')); });
$upcoming = array_values(array_filter($bookings, function($b){ return !empty($b['date']) && $b['date'] >= date('Y-m-d') && !in_array(strtolower($b['status'] ?? ''), ['cancelled','completed']); }));
usort($upcoming, function($a,$b){ return strcmp(($a['date'].$a['time']),($b['date'].$b['time'])); });
$notice = sp_take_notice();
require_once __DIR__ . '/page_helpers.php'; pageStart('My Dashboard', 'Dashboard');
?>
<main class="customer-dashboard">
  <div class="dashboard-heading"><div><p class="eyebrow">SALON PROJECT / MY ACCOUNT</p><h1>My Dashboard</h1><p class="dashboard-subtitle">Your profile and salon visits, all in one place.</p></div><a class="button button-pink" href="booking.php">＋ Book an Appointment</a></div>
  <?php if ($notice): ?><div class="sp-alert"><?=sp_h($notice['message'])?></div><?php endif; ?>
  <?php if ($error): ?><div class="sp-alert error"><?=sp_h($error)?></div><?php endif; ?>
  <div class="dashboard-grid">
    <section class="dash-card profile-card">
      <div class="card-heading"><h2>Your Profile</h2><button class="text-button" type="button" id="edit-profile-button">Edit Profile</button></div>
      <div class="profile-content"><div class="avatar-circle"><?=sp_h(strtoupper(substr($user['first_name'] ?? $user['name'],0,1).substr($user['last_name'] ?? '',0,1)))?></div><div class="profile-details"><h3><?=sp_h($user['name'])?></h3><p class="profile-email"><?=sp_h($user['email'])?></p><p class="profile-meta"><span>♙</span><?=sp_h(($user['phone'] ?? '') !== '' ? $user['phone'] : 'Add your phone number')?></p><p class="profile-meta"><span>♡</span>Salon Project customer</p></div></div>
      <form method="post" class="profile-edit-form" id="profile-edit-form" hidden><input type="hidden" name="action" value="profile"><label for="profile-name">Full name</label><input id="profile-name" name="name" value="<?=sp_h($user['name'])?>" required><label for="profile-phone">Phone number</label><input id="profile-phone" name="phone" value="<?=sp_h($user['phone'] ?? '')?>"><div class="form-actions"><button class="button button-pink" type="submit">Save Changes</button><button class="button button-light" id="cancel-edit-button" type="button">Cancel</button></div></form>
      <p class="profile-footnote">Salon Project customer</p>
    </section>
    <section class="dash-card upcoming-card">
      <div class="card-heading"><h2>Upcoming Appointment</h2><span class="count-pill"><?=count($upcoming)?></span></div>
      <?php if ($upcoming): $next = $upcoming[0]; ?>
        <div class="appointment-feature"><div class="appointment-date"><strong><?=sp_h(date('d',strtotime($next['date'])))?></strong><span><?=sp_h(date('M',strtotime($next['date'])))?></span></div><div class="appointment-details"><h3><?=sp_h($next['service_name'])?></h3><p><?=sp_h(date('l, F j, Y',strtotime($next['date'])))?></p><p><?=sp_h($next['time'])?></p><span class="status-pill status-<?=sp_h(strtolower($next['status'] ?? 'pending'))?>"><?=sp_h($next['status'] ?? 'Pending')?></span></div></div>
        <?php if (!empty($next['notes'])): ?><p class="appointment-note">Note: <?=sp_h($next['notes'])?></p><?php endif; ?>
      <?php else: ?><div class="empty-state"><span class="empty-icon">♡</span><h3>No upcoming appointments</h3><p>Ready for a refresh? Book your next visit here.</p><a class="button button-outline-dark" href="booking.php">Book an Appointment</a></div><?php endif; ?>
    </section>
    <section class="dash-card history-card">
      <div class="card-heading"><h2>Recent Booking History</h2><span class="count-pill"><?=count($bookings)?></span></div>
      <?php if ($bookings): ?><div class="booking-list"><?php foreach (array_slice($bookings,0,5) as $b): ?><article class="booking-row"><div class="booking-thumb"><?=strtolower($b['status'] ?? '')==='completed'?'✓':'✂'?></div><div class="booking-row-main"><h3><?=sp_h($b['service_name'])?></h3><p><?=!empty($b['date'])?sp_h(date('M j, Y',strtotime($b['date']))):'Date not set'?> <span>•</span> <?=sp_h($b['time'] ?? '')?></p><small>Booking <?=sp_h($b['id'] ?? '')?></small></div><span class="status-pill status-<?=sp_h(strtolower($b['status'] ?? 'pending'))?>"><?=sp_h($b['status'] ?? 'Pending')?></span></article><?php endforeach; ?></div><?php else: ?><div class="empty-state compact"><h3>No booking history yet</h3><p>Your submitted appointment requests will appear here.</p><a href="booking.php" class="text-button">Book your first appointment →</a></div><?php endif; ?>
    </section>
    <section class="dash-card notifications-card">
      <div class="card-heading"><h2>Notifications</h2><span class="notification-dot" aria-label="Notifications"></span></div>
      <div class="notification-list">
        <?php if ($notice): ?><article class="notification-row"><span class="notification-icon">✓</span><div><h3><?=sp_h($notice['message'])?></h3><p>Just now</p></div></article><?php endif; ?>
        <?php if ($upcoming): ?><article class="notification-row"><span class="notification-icon">♧</span><div><h3>Appointment request received</h3><p><?=sp_h($upcoming[0]['service_name'])?> · <?=sp_h(date('M j, Y',strtotime($upcoming[0]['date'])))?> at <?=sp_h($upcoming[0]['time'])?></p></div></article><?php endif; ?>
        <article class="notification-row"><span class="notification-icon">♡</span><div><h3>Welcome to Salon Project</h3><p>Manage your profile and appointment requests here.</p></div></article>
        <article class="notification-row"><span class="notification-icon">✧</span><div><h3>Need a new look?</h3><p>Explore our latest salon services.</p><a href="services.php" class="notification-link">Browse services →</a></div></article>
      </div>
    </section>
  </div>
  <div class="dashboard-bottom"><span>Need help with a booking?</span><a href="contact.php">Contact Salon Project →</a><span class="bottom-separator">|</span><a href="logout.php">Log out</a></div>
</main>
<script>
const editButton=document.getElementById('edit-profile-button');
const editForm=document.getElementById('profile-edit-form');
const cancelButton=document.getElementById('cancel-edit-button');
if(editButton&&editForm){editButton.addEventListener('click',()=>{editForm.hidden=!editForm.hidden;editButton.textContent=editForm.hidden?'Edit Profile':'Close';});}
if(cancelButton&&editForm){cancelButton.addEventListener('click',()=>{editForm.hidden=true;if(editButton)editButton.textContent='Edit Profile';});}
</script>
<?php salonFooter(); ?></body></html>
