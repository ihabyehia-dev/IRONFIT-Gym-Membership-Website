<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Training classes';
$q = trim((string)($_GET['q'] ?? '')); $cat = trim((string)($_GET['category'] ?? ''));
$cats = rows('SELECT * FROM categories ORDER BY id');
$sql = "SELECT cl.*,ca.name AS category,tr.full_name AS trainer_name,(SELECT COUNT(*) FROM bookings b WHERE b.class_id=cl.id AND b.status='booked') AS booked FROM classes cl JOIN categories ca ON ca.id=cl.category_id JOIN trainers tr ON tr.id=cl.trainer_id WHERE cl.is_active=1 AND cl.starts_at>NOW()";
$params=[];
if ($q !== '') { $sql .= " AND (cl.title LIKE ? OR cl.description LIKE ? OR tr.full_name LIKE ?)"; $params=array_fill(0,3,'%'.$q.'%'); }
if ($cat !== '') { $sql .= ' AND ca.name=?'; $params[]=$cat; }
$sql .= ' ORDER BY cl.starts_at ASC';
$classes=rows($sql,$params);
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">MOVE WITH PURPOSE</p><h1>FIND YOUR <em>CLASS.</em></h1><p>Find your pace, pick a time, and book a spot with your favorite coach.</p></div></section>
<section class="section section-light"><div class="container"><form class="filter-bar" method="get" action="classes.php" role="search">
<div class="form-field"><label for="search">Search classes</label><input id="search" name="q" type="search" placeholder="Class, trainer, or keyword" value="<?= h($q) ?>"></div>
<div class="form-field"><label for="category">Training category</label><select id="category" name="category"><option value="">All categories</option><?php foreach ($cats as $c): ?><option value="<?= h($c['name']) ?>" <?= $cat===$c['name']?'selected':'' ?>><?= h($c['name']) ?></option><?php endforeach; ?></select></div>
<button class="btn btn-gold" type="submit">Search classes ↗</button><a class="reset" href="classes.php">Reset</a></form>
<div class="result-heading"><h2><?= count($classes) ?> upcoming <?= count($classes)===1?'class':'classes' ?></h2><p>All session times are sample local gym times.</p></div>
<?php if (!$classes): ?><div class="empty"><h3>No classes found</h3><p>Try another search or choose a different training category.</p><a class="btn btn-outline-dark" href="classes.php">Clear filters</a></div><?php else: ?><div class="class-grid">
<?php foreach ($classes as $cl): ?><article class="class-card"><a class="class-card-image" href="class.php?id=<?= (int)$cl['id'] ?>"><img src="<?= h(class_photo($cl['category'])) ?>" alt="Illustration for <?= h($cl['category']) ?> training"><span class="tag tag-floating"><?= h($cl['category']) ?></span></a><div class="class-card-body"><p class="meta"><?= date_fmt($cl['starts_at']) ?> · <?= time_fmt($cl['starts_at']) ?></p><h3><a href="class.php?id=<?= (int)$cl['id'] ?>"><?= h($cl['title']) ?></a></h3><p>With <?= h($cl['trainer_name']) ?> · <?= h($cl['level']) ?></p><div class="class-card-foot"><span><?= (int)$cl['duration_minutes'] ?> min · <?= max(0,(int)$cl['capacity']-(int)$cl['booked']) ?> spots left</span><a href="class.php?id=<?= (int)$cl['id'] ?>" aria-label="Class details">↗</a></div></div></article><?php endforeach; ?>
</div><?php endif; ?></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
