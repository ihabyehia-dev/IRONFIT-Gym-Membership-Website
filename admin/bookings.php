<?php
require_once __DIR__.'/../includes/functions.php';require_admin();$admin_title='Class bookings';
if($_SERVER['REQUEST_METHOD']==='POST'){post_only();$id=(int)($_POST['id']??0);if($id)execute_sql("UPDATE bookings SET status='cancelled' WHERE id=?",[$id]);flash('success','Booking cancelled.');redirect('bookings.php');}
$bookings=rows('SELECT b.id,b.status,b.created_at,u.full_name,u.email,c.title,c.starts_at FROM bookings b JOIN users u ON u.id=b.user_id JOIN classes c ON c.id=b.class_id ORDER BY b.created_at DESC');
include __DIR__.'/../includes/admin_header.php';
?>
<div class="admin-panel"><div class="panel-title"><h2>All reservations</h2></div><div class="table-wrap"><table><thead><tr><th>Member</th><th>Class</th><th>Date</th><th>Status</th><th>Action</th></tr></thead><tbody><?php foreach($bookings as $b): ?><tr><td><strong><?= h($b['full_name']) ?></strong><br><small><?= h($b['email']) ?></small></td><td><?= h($b['title']) ?></td><td><?= date_fmt($b['starts_at']) ?></td><td><span class="status <?= h($b['status']) ?>"><?= h($b['status']) ?></span></td><td><?php if($b['status']==='booked'): ?><form method="post" data-confirm="Cancel this member's booking?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$b['id'] ?>"><button class="danger-link" type="submit">Cancel</button></form><?php else: ?>—<?php endif; ?></td></tr><?php endforeach; ?><?php if(!$bookings): ?><tr><td colspan="5">No bookings found.</td></tr><?php endif; ?></tbody></table></div></div>
<?php include __DIR__.'/../includes/admin_footer.php'; ?>
