<?php
require_once __DIR__.'/includes/functions.php';
$page_title='Our coaches';
$trainers=rows('SELECT * FROM trainers WHERE is_active=1 ORDER BY id');
include __DIR__.'/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">PEOPLE WHO PUSH YOU FORWARD</p><h1>MEET YOUR <em>COACHES.</em></h1><p>Expert guidance, genuine encouragement, and a team that takes your progress seriously.</p></div></section>
<section class="section section-light"><div class="container"><div class="trainer-grid">
<?php foreach($trainers as $i=>$t): ?><article class="trainer-card"><div class="trainer-art trainer-tone-<?= (int)$i%4 ?>"><img src="assets/img/trainer-<?= ($i % 4) + 1 ?>.jpg" alt="Fitness trainer portrait, illustrative demo image"><span class="trainer-number"><?= str_pad((string)($i+1),2,'0',STR_PAD_LEFT) ?></span></div><div class="trainer-info"><p class="eyebrow dark"><?= h(strtoupper($t['specialty'])) ?></p><h2><?= h($t['full_name']) ?></h2><p><?= h($t['bio']) ?></p><span class="trainer-years"><?= (int)$t['experience_years'] ?> YEARS EXPERIENCE</span></div></article><?php endforeach; ?></div></div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
