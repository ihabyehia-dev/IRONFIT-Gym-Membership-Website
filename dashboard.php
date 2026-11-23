<?php
require_once __DIR__.'/includes/functions.php';require_login();
if(is_admin())redirect('admin/index.php');
$user=current_user();$page_title='My dashboard';$member=active_membership((int)$user['id']);
$bookings=rows("SELECT b.*,c.title,c.starts_at,c.duration_minutes,cat.name AS category,tr.full_name AS trainer FROM bookings b JOIN classes c ON c.id=b.class_id JOIN categories cat ON cat.id=c.category_id JOIN trainers tr ON tr.id=c.trainer_id WHERE b.user_id=? AND b.status='booked' ORDER BY c.starts_at",[$user['id']]);
include __DIR__.'/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">MEMBER DASHBOARD</p><h1>HEY, <em><?= h(strtoupper(explode(' ',$user['full_name'])[0])) ?>.</em></h1><p>Here is your membership and upcoming training schedule.</p></div></section>
<section class="section section-light"><div class="container dashboard-grid"><div class="dashboard-left"><p class="eyebrow dark">YOUR ACCOUNT</p><h2>MY MEMBERSHIP</h2>
<?php if($member): ?><div class="membership-summary"><div><span class="small-muted">CURRENT PLAN</span><strong><?= h(strtoupper($member['plan_name'])) ?></strong></div><span class="pill pill-green">ACTIVE</span><p>Active until <?= date_fmt($member['end_date']) ?></p><a href="plans.php" class="btn btn-outline-dark">Change plan ↗</a></div>
<?php else: ?><div class="membership-summary"><h3>No active membership</h3><p>Choose a membership plan to get started.</p><a class="btn btn-gold" href="plans.php">See memberships ↗</a></div><?php endif; ?>
<div class="profile-box"><strong>PROFILE</strong><p><?= h($user['full_name']) ?></p><p><?= h($user['email']) ?></p><span class="small-muted">Your account was created for the university demo.</span></div></div>
<div class="dashboard-right"><div class="row-between"><div><p class="eyebrow dark">KEEP SHOWING UP</p><h2>MY BOOKINGS</h2></div><a class="btn btn-outline-dark" href="classes.php">Browse classes ↗</a></div>
<?php if(!$bookings): ?><div class="empty"><h3>No bookings yet</h3><p>Browse the classes and reserve your first session.</p></div><?php else: ?>
<div class="booking-list"><?php foreach($bookings as $b): ?><div class="booking-line"><span class="date-block"><strong><?= date('d',strtotime($b['starts_at'])) ?></strong><small><?= date('M',strtotime($b['starts_at'])) ?></small></span><div><h3><a href="class.php?id=<?= (int)$b['class_id'] ?>"><?= h($b['title']) ?></a></h3><p><?= h($b['category']) ?> · <?= h($b['trainer']) ?> · <?= time_fmt($b['starts_at']) ?></p></div><form method="post" action="booking.php" data-confirm="Cancel this booking?"><?= csrf_field() ?><input type="hidden" name="action" value="cancel"><input type="hidden" name="class_id" value="<?= (int)$b['class_id'] ?>"><button class="btn-link" type="submit">Cancel</button></form></div><?php endforeach; ?></div><?php endif; ?></div></div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
