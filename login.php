<?php
require_once __DIR__.'/_bootstrap.php';
if (!empty($_SESSION['sp_admin']) && ($_SESSION['sp_admin']['role']??'')==='admin') { header('Location: index.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $email=trim($_POST['email']??''); $password=$_POST['password']??'';
    if ($email==='' || $password==='') $error='Enter your administrator email and password.';
    else {
        $stmt=$conn->prepare('SELECT user_id,first_name,last_name,email,password,role FROM user_info WHERE email=? LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('s',$email); $stmt->execute(); $stmt->store_result();
            if ($stmt->num_rows===1) {
                $stmt->bind_result($id,$first,$last,$storedEmail,$hash,$role); $stmt->fetch();
                if ($role==='admin' && password_verify($password,$hash)) {
                    session_regenerate_id(true);
                    $_SESSION['sp_admin']=['id'=>(int)$id,'first_name'=>$first,'last_name'=>$last,'email'=>$storedEmail,'role'=>'admin'];
                    header('Location: index.php'); exit;
                }
            }
            $stmt->close();
        }
        $error='Invalid administrator credentials or this account does not have admin access.';
    }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login | Salon Project</title><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="admin.css"></head><body><main class="login-wrap"><section class="login-card"><a class="brand" href="../index.php" aria-label="Salon Project home"><img class="brand-logo-image" src="../salon_project_logo3.png" alt="Salon Project"></a><p class="eyebrow">ADMINISTRATOR ACCESS</p><h1>Welcome back.</h1><p class="muted">Sign in to manage your salon.</p><?php if($error):?><div class="login-error"><?=ah($error)?></div><?php endif;?><form method="post"><div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" autocomplete="username" required></div><div class="field"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required></div><button class="button pink" type="submit">Log In to Admin</button></form><p class="muted" style="margin-top:22px"><a href="../index.php">← Back to Salon Project</a></p></section></main></body></html>