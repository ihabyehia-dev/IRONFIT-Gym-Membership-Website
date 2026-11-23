<?php
require_once __DIR__.'/../includes/functions.php';require_admin();$admin_title='Dashboard';
$stats=[
 'members'=>(int)one("SELECT COUNT(*) AS n FROM users WHERE role='member'")['n'],
 'classes'=>(int)one('SELECT COUNT(*) AS n FROM classes')['n'],
 'bookings'=>(int)one("SELECT COUNT(*) AS n FROM bookings WHERE status='booked'")['n'],
 'unread'=>(int)one('SELECT COUNT(*) AS n FROM messages WHERE is_read=0')['n'],
];
$latest=rows("SELECT b.id,u.full_name AS member_name,c.title AS class_title,c.starts_at,b.status FROM bookings b JOIN users u ON u.id=b.user_id JOIN classes c ON c.id=b.class_id ORDER BY b.created_at DESC LIMIT 8");
include __DIR__.'/../includes/admin_header.php';
?>
<div class="stat-grid"><article><span>MEMBERS</span><strong><?= $stats['members'] ?></strong><small>Registered student members</small></article><article><span>CLASSES</span><strong><?= $stats['classes'] ?></strong><small>Total scheduled sessions</small></article><article><span>ACTIVE BOOKINGS</span><strong><?= $stats['bookings'] ?></strong><small>Current reservations</small></article><article><span>NEW MESSAGES</span><strong><?= $stats['unread'] ?></strong><small>Waiting in the inbox</small></article></div>
<div class="admin-panel"><div class="panel-title"><h2>Recent reservations</h2><a class="btn btn-gold btn-sm" href="classes.php">Manage classes ↗</a></div><div class="table-wrap"><table><thead><tr><th>Member</th><th>Class</th><th>Date</th><th>Status</th></tr></thead><tbody><?php foreach($latest as $b): ?><tr><td><?= h($b['member_name']) ?></td><td><?= h($b['class_title']) ?></td><td><?= date_fmt($b['starts_at']) ?></td><td><span class="status <?= h($b['status']) ?>"><?= h($b['status']) ?></span></td></tr><?php endforeach; ?><?php if(!$latest): ?><tr><td colspan="4">No bookings yet.</td></tr><?php endif; ?></tbody></table></div></div>
<div class="admin-note"><strong>Classroom demo reminder:</strong> This dashboard is built with PHP and MySQL. Counts are live queries. Update content here, then refresh the public website to see changes.</div>
<?php include __DIR__.'/../includes/admin_footer.php'; ?>
