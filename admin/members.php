<?php
require_once __DIR__.'/../includes/functions.php';require_admin();$admin_title='Registered members';
$members=rows("SELECT u.id,u.full_name,u.email,u.created_at,(SELECT p.name FROM memberships m JOIN plans p ON p.id=m.plan_id WHERE m.user_id=u.id AND m.status='active' AND m.end_date>=CURDATE() ORDER BY m.id DESC LIMIT 1) AS active_plan FROM users u WHERE u.role='member' ORDER BY u.created_at DESC");
include __DIR__.'/../includes/admin_header.php';
?>
<div class="admin-panel"><div class="panel-title"><h2>Member directory</h2></div><div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Active plan</th><th>Joined</th></tr></thead><tbody><?php foreach($members as $m): ?><tr><td><strong><?= h($m['full_name']) ?></strong></td><td><?= h($m['email']) ?></td><td><?= h($m['active_plan']??'None') ?></td><td><?= date_fmt($m['created_at']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php include __DIR__.'/../includes/admin_footer.php'; ?>
