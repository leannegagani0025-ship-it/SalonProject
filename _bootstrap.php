<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../customer_helpers.php';
function ah($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function admin_required() {
    if (empty($_SESSION['sp_admin']) || ($_SESSION['sp_admin']['role'] ?? '') !== 'admin') {
        header('Location: login.php'); exit;
    }
}
function admin_header($title, $active) {
    $links = ['Dashboard'=>'index.php','Appointments'=>'appointments.php','Customers'=>'customers.php','Services'=>'services.php','Settings'=>'settings.php'];
    ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?=ah($title)?> | Salon Project Admin</title><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="admin.css"></head><body><div class="admin-shell"><aside class="sidebar"><a class="brand" href="../index.php" aria-label="Salon Project home"><img class="brand-logo-image" width="150" height="52" src="../salon_project_logo3.png" alt="Salon Project"></a><p class="side-label">ADMIN PANEL</p><?php foreach($links as $label=>$href): ?><a class="side-link <?=$active===$label?'active':''?>" href="<?=ah($href)?>"><span class="nav-icon" aria-hidden="true"><?php switch($label){case 'Dashboard': ?><svg viewBox="0 0 24 24"><path d="m3 10 9-7 9 7"/><path d="M5 9v11h14V9M9 20v-7h6v7"/></svg><?php break; case 'Appointments': ?><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg><?php break; case 'Customers': ?><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="4"/><path d="M2 21v-2a7 7 0 0 1 14 0v2M17 4a4 4 0 0 1 0 8M19 14a5 5 0 0 1 3 5v2"/></svg><?php break; case 'Services': ?><svg viewBox="0 0 24 24"><path d="M12 3l1.7 5.3L19 6l-2.3 5.3L22 13l-5.3 1.7L19 20l-5.3-2.3L12 23l-1.7-5.3L5 20l2.3-5.3L2 13l5.3-1.7L5 6l5.3 2.3z"/></svg><?php break; default: ?><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.5 2.6-1.7-.7a8 8 0 0 1-1.7 1l-.3 1.9h-3l-.3-1.9a8 8 0 0 1-1.7-1l-1.7.7-1.5-2.6 1.4-1.1a7 7 0 0 1 0-2l-1.4-1.1 1.5-2.6 1.7.7a8 8 0 0 1 1.7-1L12.7 7h3l.3 1.9a8 8 0 0 1 1.7 1l1.7-.7 1.5 2.6-1.4 1.1a7 7 0 0 1-.1 2z"/></svg><?php } ?></span><?=ah($label)?></a><?php endforeach; ?><div class="side-user"><span class="avatar"><?=ah(strtoupper(substr($_SESSION['sp_admin']['first_name'] ?? 'A',0,1)))?></span><div><b><?=ah(trim(($_SESSION['sp_admin']['first_name']??'Admin').' '.($_SESSION['sp_admin']['last_name']??'')))?></b><small>Super Administrator</small></div></div></aside><main class="main-area"><header class="topbar"><div><span class="eyebrow">SALON PROJECT / ADMIN</span><h1><?=ah($title)?></h1></div><a class="button dark" href="logout.php">Log Out ↗</a></header>
    <?php if (!empty($_SESSION['admin_notice'])): ?><div class="notice"><?=ah($_SESSION['admin_notice'])?></div><?php unset($_SESSION['admin_notice']); endif; ?>
<?php
}
function admin_footer(){?></main></div></body></html><?php }
function admin_count($conn, $sql) { $r=$conn->query($sql); if(!$r)return 0; $row=$r->fetch_row(); return (int)($row[0]??0); }
function admin_status_class($status) { return 'status-'.strtolower(preg_replace('/[^a-z]/i','',(string)$status)); }
?>