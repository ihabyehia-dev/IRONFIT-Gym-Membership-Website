<?php
require_once __DIR__.'/includes/functions.php';
if(logged_in()) redirect('dashboard.php');
$page_title='Create an account';
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $name=form_string('name',100);$email=strtolower(form_string('email',150));$password=(string)($_POST['password']??'');$confirm=(string)($_POST['confirm']??'');
 if(text_length($name)<2) $errors[]='Please enter your full name (at least 2 characters).';
 if(!valid_email($email)) $errors[]='Please enter a valid email.';
 if(strlen($password)<8 || strlen($password)>128) $errors[]='Password must contain 8 to 128 characters.';
 if($password!==$confirm) $errors[]='Passwords do not match.';
 if(!$errors && one('SELECT id FROM users WHERE email=?',[$email])) $errors[]='An account with this email already exists.';
 if(!$errors) {try{execute_sql("INSERT INTO users(full_name,email,password_hash,role) VALUES(?,?,?,'member')",[$name,$email,password_hash($password,PASSWORD_DEFAULT)]);flash('success','Account created! Log in to choose your gym plan.');redirect('login.php');}catch(PDOException $e){$errors[]='Unable to create account. Try another email.';}}
}
include __DIR__.'/includes/header.php';
?>
<section class="auth-section"><div class="container auth-layout"><div class="auth-promo"><p class="eyebrow">YOUR JOURNEY BEGINS HERE</p><h1>JOIN THE<br><em>STRONGER</em><br>SIDE.</h1><p>Find a plan, book a class, and start showing up for yourself.</p><img src="assets/img/strength.svg" alt="Original strength training illustration"></div><div class="auth-card"><p class="eyebrow dark">NEW HERE?</p><h2>CREATE ACCOUNT</h2><p>Already a member? <a href="login.php">Sign in</a></p><?php if($errors): ?><div class="error-box" role="alert"><?php foreach($errors as $e): ?><p><?= h($e) ?></p><?php endforeach; ?></div><?php endif; ?><form method="post" class="validate-form"><?= csrf_field() ?><div class="form-field"><label for="name">Full name</label><input type="text" id="name" name="name" required minlength="2" maxlength="100" autocomplete="name" value="<?= h($_POST['name']??'') ?>"></div><div class="form-field"><label for="email">Email</label><input id="email" name="email" type="email" required maxlength="150" autocomplete="email" value="<?= h($_POST['email']??'') ?>"></div><div class="form-field"><label for="password">Password (8 characters minimum)</label><input id="password" name="password" type="password" required minlength="8" maxlength="128" autocomplete="new-password"></div><div class="form-field"><label for="confirm">Confirm password</label><input id="confirm" name="confirm" type="password" required minlength="8" autocomplete="new-password"></div><button class="btn btn-gold full" type="submit">Create my account ↗</button></form><p class="tiny">Demo accounts are for classroom practice. Do not use your actual personal password.</p></div></div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
