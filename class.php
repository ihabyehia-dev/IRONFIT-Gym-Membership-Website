<?php
require_once __DIR__ . '/includes/functions.php';
$id=(int)($_GET['id'] ?? 0);
$cl=one("SELECT cl.*,cat.name AS category,tr.full_name AS trainer_name,tr.specialty AS trainer_specialty,(SELECT COUNT(*) FROM bookings b WHERE b.class_id=cl.id AND b.status='booked') AS booked FROM classes cl JOIN categories cat ON cat.id=cl.category_id JOIN trainers tr ON tr.id=cl.trainer_id WHERE cl.id=? AND cl.is_active=1",[$id]);
if (!$cl) { http_response_code(404); $page_title='Class not found'; include __DIR__.'/includes/header.php'; echo '<section class="section section-light"><div class="container empty"><h1>Class not found</h1><a href="classes.php">Back to classes</a></div></section>'; include __DIR__.'/includes/footer.php'; exit; }
$page_title=$cl['title']; $spaces=max(0,(int)$cl['capacity']-(int)$cl['booked']);
$my_booking = logged_in() ? one("SELECT status FROM bookings WHERE user_id=? AND class_id=?",[current_user()['id'],$id]) : false;
$can_book = strtotime($cl['starts_at'])>time() && $spaces>0 && (!$my_booking || $my_booking['status']!=='booked');
$member = logged_in() ? active_membership((int)current_user()['id']) : false;
include __DIR__.'/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow"><a class="link-light" href="classes.php">ALL CLASSES</a> / <?= h(strtoupper($cl['category'])) ?></p><h1><?= h(strtoupper($cl['title'])) ?><em>.</em></h1><p>Ready to show up? See the details and reserve your place.</p></div></section>
<section class="section section-light"><div class="container detail-grid"><div><img class="detail-image" src="<?= h(class_photo($cl['category'])) ?>" alt="<?= h($cl['category']) ?> illustration"><div class="detail-content"><p class="eyebrow dark">ABOUT THIS SESSION</p><h2>WHAT TO EXPECT</h2><p><?= nl2br(h($cl['description'])) ?></p><h3>Meet your coach</h3><p><strong><?= h($cl['trainer_name']) ?></strong> — <?= h($cl['trainer_specialty']) ?></p></div></div>
<div><div class="booking-panel"><span class="pill"><?= h($cl['category']) ?></span><h2>YOUR SESSION</h2><dl class="facts"><div><dt>Date</dt><dd><?= date_fmt($cl['starts_at']) ?></dd></div><div><dt>Start time</dt><dd><?= time_fmt($cl['starts_at']) ?></dd></div><div><dt>Duration</dt><dd><?= (int)$cl['duration_minutes'] ?> minutes</dd></div><div><dt>Level</dt><dd><?= h($cl['level']) ?></dd></div><div><dt>Available spots</dt><dd><?= $spaces ?> / <?= (int)$cl['capacity'] ?></dd></div></dl>
<?php if (!logged_in()): ?><p class="note">Log in to book a class.</p><a class="btn btn-gold full" href="login.php">Login to book ↗</a>
<?php elseif ($my_booking && $my_booking['status']==='booked'): ?><p class="success-note">✓ You're booked for this session.</p><form method="post" action="booking.php" data-confirm="Cancel this class booking?"><?= csrf_field() ?><input type="hidden" name="class_id" value="<?= $id ?>"><input type="hidden" name="action" value="cancel"><button class="btn btn-outline-dark full" type="submit">Cancel booking</button></form>
<?php elseif (!$member): ?><p class="note">An active membership is required for bookings.</p><a class="btn btn-gold full" href="plans.php">Choose membership ↗</a>
<?php elseif (!(int)$member['allows_classes']): ?><p class="note">Basic members can use the gym floor. Upgrade to Plus or Elite for group classes.</p><a class="btn btn-gold full" href="plans.php">Upgrade membership ↗</a>
<?php elseif ($can_book): ?><form method="post" action="booking.php"><?= csrf_field() ?><input type="hidden" name="class_id" value="<?= $id ?>"><input type="hidden" name="action" value="book"><button type="submit" class="btn btn-gold full">Reserve my spot ↗</button></form>
<?php else: ?><p class="note">This session is full or has already started.</p><a href="classes.php" class="btn btn-outline-dark full">Other classes</a><?php endif; ?><small class="tiny">Bookings are free demo reservations and do not charge money.</small></div></div></div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
