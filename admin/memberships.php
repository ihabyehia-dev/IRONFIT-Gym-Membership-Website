<?php
require_once __DIR__.'/../includes/functions.php';require_admin();$admin_title='Memberships';
if($_SERVER['REQUEST_METHOD']==='POST'){post_only();$id=(int)($_POST['id']??0);if($id)execute_sql("UPDATE memberships SET status='cancelled' WHERE id=?",[$id]);flash('success','Membership cancelled in the demo database.');redirect('memberships.php');}
$memberships=rows('SELECT m.*,u.full_name,u.email,p.name AS plan_name FROM memberships m JOIN users u ON u.id=m.user_id JOIN plans p ON p.id=m.plan_id ORDER BY m.created_at DESC');
include __DIR__.'/../includes/admin_header.php';
?>
<div class="admin-panel"><div class="panel-title"><h2>Membership history</h2></div><div class="table-wrap"><table><thead><tr><th>Member</th><th>Plan</th><th>Start / end</th><th>Status</th><th>Action</th></tr></thead><tbody><?php foreach($memberships as $m): ?><tr><td><strong><?= h($m['full_name']) ?></strong><br><small><?= h($m['email']) ?></small></td><td><?= h($m['plan_name']) ?></td><td><?= h($m['start_date']) ?><br><?= h($m['end_date']) ?></td><td><span class="status <?= h($m['status']) ?>"><?= h($m['status']) ?></span></td><td><?php if($m['status']==='active'): ?><form method="post" data-confirm="Cancel this membership?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button type="submit" class="danger-link">Cancel</button></form><?php else: ?>—<?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php include __DIR__.'/../includes/admin_footer.php'; ?>
