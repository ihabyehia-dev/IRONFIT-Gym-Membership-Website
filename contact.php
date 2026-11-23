<?php
require_once __DIR__.'/includes/functions.php';
$page_title='Contact us';
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $name=form_string('name',100);$email=form_string('email',150);$subject=form_string('subject',160);$message=form_string('message',3000);
 if(text_length($name)<2) $errors[]='Enter your name (at least 2 characters).';
 if(!valid_email($email)) $errors[]='Enter a valid email address.';
 if(text_length($subject)<3) $errors[]='Enter a subject (at least 3 characters).';
 if(text_length($message)<10) $errors[]='Your message must be at least 10 characters.';
 if(!$errors) {execute_sql('INSERT INTO messages(user_id,sender_name,sender_email,subject,message) VALUES(?,?,?,?,?)',[logged_in()?current_user()['id']:null,$name,$email,$subject,$message]);flash('success','Message sent! Our fictional gym admin can now see it in the dashboard.');redirect('contact.php');}
}
include __DIR__.'/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">WE'RE HERE FOR YOU</p><h1>LET'S <em>CONNECT.</em></h1><p>Questions about memberships, classes, or your next workout? Drop us a message.</p></div></section>
<section class="section section-light"><div class="container contact-grid"><div><p class="eyebrow dark">DROP BY OR SAY HELLO</p><h2>GET IN <span class="accent">TOUCH.</span></h2><div class="contact-details"><div><strong>OUR LOCATION</strong><p>Beirut, Lebanon (demo location)</p></div><div><strong>OPENING HOURS</strong><p>Monday–Saturday: 6 AM–10 PM<br>Sunday: 8 AM–6 PM</p></div><div><strong>EMAIL</strong><p>hello@ironfit.example (fictional)</p></div></div><p class="tiny">This is a classroom demo. Form submissions are stored in MySQL; they are not emailed.</p></div><div class="form-card"><h3>SEND US A MESSAGE</h3><?php if($errors): ?><div class="error-box" role="alert"><?php foreach($errors as $e): ?><p><?= h($e) ?></p><?php endforeach; ?></div><?php endif; ?><form method="post" class="validate-form"><?= csrf_field() ?><div class="form-field"><label for="name">Full name *</label><input required minlength="2" maxlength="100" type="text" id="name" name="name" value="<?= h($_POST['name'] ?? (current_user()['full_name']??'')) ?>"></div><div class="form-field"><label for="email">Email address *</label><input required type="email" id="email" name="email" value="<?= h($_POST['email'] ?? (current_user()['email']??'')) ?>"></div><div class="form-field"><label for="subject">Subject *</label><input required minlength="3" maxlength="160" type="text" id="subject" name="subject" value="<?= h($_POST['subject']??'') ?>"></div><div class="form-field"><label for="message">Message *</label><textarea id="message" required minlength="10" name="message" rows="5"><?= h($_POST['message']??'') ?></textarea></div><button class="btn btn-gold full" type="submit">Send message ↗</button></form></div></div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
