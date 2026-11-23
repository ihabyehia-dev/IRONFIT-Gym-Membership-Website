<?php
require_once __DIR__.'/includes/functions.php';
if(logged_in()) redirect('dashboard.php');
$page_title='Member login';$error='';
if($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();$email=strtolower(form_string('email',150));$password=(string)($_POST['password']??'');
 $user=one('SELECT id,full_name,email,password_hash,role FROM users WHERE email=?',[$email]);
 if($user && password_verify($password,$user['password_hash'])){session_regenerate_id(true);$_SESSION['user']=['id'=>(int)$user['id'],'full_name'=>$user['full_name'],'email'=>$user['email'],'role'=>$user['role']];flash('success','Welcome back, '.$user['full_name'].'!');redirect($user['role']==='admin'?'admin/index.php':'dashboard.php');}
 $error='Incorrect email or password.';
}
include __DIR__.'/includes/header.php';
?>
<section class="auth-section"><div class="container auth-layout"><div class="auth-promo"><p class="eyebrow">WELCOME BACK</p><h1>THE WORK<br><em>CONTINUES.</em></h1><p>Every great session starts by showing up.</p><img src="assets/img/boxing.svg" alt="Original boxing workout illustration"></div><div class="auth-card"><p class="eyebrow dark">MEMBER ACCESS</p><h2>LOG IN</h2><p>New to IRONFIT? <a href="register.php">Create an account</a></p><?php if($error): ?><div class="error-box" role="alert"><?= h($error) ?></div><?php endif; ?><form method="post" class="validate-form"><?= csrf_field() ?><div class="form-field"><label for="email">Email address</label><input id="email" name="email" type="email" required autocomplete="email" value="<?= h($_POST['email']??'') ?>"></div><div class="form-field"><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"></div><button class="btn btn-gold full" type="submit">Login ↗</button></form><div class="demo-hint"><strong>Local classroom demo</strong><p>Member: <code>member@ironfit.test</code><br>Password: <code>Member123!</code></p><p>Admin: <code>admin@ironfit.test</code><br>Password: <code>Admin123!</code></p></div></div></div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
