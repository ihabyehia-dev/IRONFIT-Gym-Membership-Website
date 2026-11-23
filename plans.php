<?php
require_once __DIR__.'/includes/functions.php';
$page_title='Membership plans';
$plans=rows('SELECT * FROM plans WHERE is_active=1 ORDER BY monthly_price');
$member=logged_in()?active_membership((int)current_user()['id']):false;
include __DIR__.'/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">FIND YOUR FIT</p><h1>MORE THAN A <em>MEMBERSHIP.</em></h1><p>Choose a plan that matches your goals. No real payments are collected in this university demo.</p></div></section>
<section class="section section-light"><div class="container"><div class="section-heading"><div><p class="eyebrow dark">ONE MONTH AT A TIME</p><h2>YOUR PLAN. <span class="accent">YOUR POWER.</span></h2></div></div><div class="plans-grid">
<?php foreach($plans as $p): ?><article class="plan-card <?= $p['featured']?'featured':'' ?>"><?php if($p['featured']): ?><span class="most-popular">MOST POPULAR</span><?php endif; ?><p class="plan-name"><?= h(strtoupper($p['name'])) ?></p><h3><?= money($p['monthly_price']) ?><small>/ month</small></h3><p><?= h($p['description']) ?></p><ul><?php foreach(explode('|',$p['perks']) as $perk): ?><li><span>✓</span><?= h(trim($perk)) ?></li><?php endforeach; ?></ul>
<?php if(!logged_in()): ?><a class="btn <?= $p['featured']?'btn-gold':'btn-outline' ?>" href="register.php">Join with <?= h($p['name']) ?> ↗</a><?php elseif(is_admin()): ?><span class="tiny">Admin demo account — select a member account to join.</span><?php elseif($member && (int)$member['plan_id']===(int)$p['id']): ?><span class="btn btn-muted">Your current plan ✓</span><?php else: ?><form method="post" action="membership.php" data-confirm="Activate this plan for one demo month? No payment will be made."><?= csrf_field() ?><input type="hidden" name="plan_id" value="<?= (int)$p['id'] ?>"><button class="btn <?= $p['featured']?'btn-gold':'btn-outline' ?>" type="submit"><?= $member?'Switch to':'Activate' ?> <?= h($p['name']) ?> ↗</button></form><?php endif; ?></article><?php endforeach; ?>
</div><div class="disclaimer"><strong>For demonstration only:</strong> activating or changing a membership updates the local MySQL database. No card details, payment, invoices or real gym access are involved.</div></div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
