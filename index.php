<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Train hard. Live strong.';
$classes = rows("SELECT cl.*, cat.name AS category, tr.full_name AS trainer_name,
    (SELECT COUNT(*) FROM bookings b WHERE b.class_id=cl.id AND b.status='booked') AS booked
    FROM classes cl JOIN categories cat ON cat.id=cl.category_id
    JOIN trainers tr ON tr.id=cl.trainer_id
    WHERE cl.is_active=1 AND cl.starts_at > NOW()
    ORDER BY cl.starts_at LIMIT 3");
$plans = rows('SELECT * FROM plans WHERE is_active=1 ORDER BY monthly_price ASC LIMIT 3');
$programs = [
  ['name'=>'Strength','filename'=>'strength-photo.jpg','frequency'=>'Mon / Wed / Fri','text'=>'Build strength with expert coaching.'],
  ['name'=>'Boxing','filename'=>'boxing-photo.jpg','frequency'=>'Tue / Thu','text'=>'Technique, confidence and conditioning.'],
  ['name'=>'Cardio','filename'=>'cardio-photo.jpg','frequency'=>'Every day','text'=>'Boost endurance and energy.'],
  ['name'=>'HIIT','filename'=>'hiit-photo.jpg','frequency'=>'Mon / Wed / Sat','text'=>'Fast-paced training that challenges you.'],
  ['name'=>'Mobility','filename'=>'mobility-photo.jpg','frequency'=>'Tue / Thu / Sun','text'=>'Move better, recover and reset.'],
];
include __DIR__ . '/includes/header.php';
?>
<section class="premium-hero" aria-labelledby="hero-heading">
  <div class="premium-hero-image" role="img" aria-label="Athlete lifting a dumbbell in a contemporary dark gym"></div>
  <div class="premium-hero-overlay"></div>
  <div class="container premium-hero-content">
    <p class="gold-overline"><span>IRONFIT</span> GYM &amp; FITNESS CLUB</p>
    <h1 id="hero-heading">TRAIN HARD.<br><em>LIVE STRONG.</em></h1>
    <p class="premium-hero-lede">Modern facilities, dedicated coaches, and flexible memberships to help you reach your goals. Your next chapter starts here.</p>
    <div class="premium-actions">
      <a class="btn btn-gold btn-lg" href="plans.php"><span aria-hidden="true">◆</span> Explore memberships</a>
      <a class="btn btn-outline btn-lg" href="classes.php"><span aria-hidden="true">▦</span> Book a class</a>
    </div>
    <div class="hero-proof"><span class="proof-stars" aria-hidden="true">★★★★★</span> <strong>Made for your progress</strong><span class="proof-divider"></span><span>All fitness levels welcome</span></div>
  </div>
  <div class="hero-side-label" aria-hidden="true">NO EXCUSES. JUST PROGRESS. / 2026</div>
</section>

<section class="premium-section premium-memberships" id="memberships">
  <div class="container">
    <div class="center-title"><span class="title-line"></span><div><p class="gold-overline">01 / FIND YOUR FIT</p><h2>CHOOSE YOUR <em>MEMBERSHIP</em></h2></div><span class="title-line"></span></div>
    <div class="premium-plan-grid">
    <?php foreach ($plans as $p): ?>
      <article class="premium-plan <?= $p['featured'] ? 'premium-plan-featured' : '' ?>">
        <?php if ($p['featured']): ?><span class="premium-popular">★ MOST POPULAR</span><?php endif; ?>
        <div class="premium-plan-heading"><span class="plan-icon" aria-hidden="true"><?= $p['featured'] ? '♛' : ($p['monthly_price'] > 60 ? '◇' : '✦') ?></span><div><h3><?= h(strtoupper($p['name'])) ?></h3><p><?= h($p['description']) ?></p></div></div>
        <div class="premium-plan-price"><?= money($p['monthly_price']) ?><span>/ month</span></div>
        <ul class="premium-perks"><?php foreach (explode('|', $p['perks']) as $perk): ?><li><span aria-hidden="true">✓</span><?= h(trim($perk)) ?></li><?php endforeach; ?></ul>
        <a class="btn <?= $p['featured'] ? 'btn-gold' : 'btn-outline' ?> premium-plan-button" href="plans.php">Choose <?= h($p['name']) ?> <span aria-hidden="true">↗</span></a>
      </article>
    <?php endforeach; ?>
    </div>
    <p class="premium-note">Membership activation is a classroom demonstration. No payment or bank details are collected.</p>
  </div>
</section>

<section class="premium-section premium-programs" id="programs">
  <div class="container">
    <div class="premium-section-header"><div><p class="gold-overline">02 / FIND YOUR ENERGY</p><h2>BOOK A <em>CLASS</em></h2></div><a class="premium-arrow-link" href="classes.php">View all classes <span aria-hidden="true">↗</span></a></div>
    <div class="premium-program-grid">
      <?php foreach($programs as $i => $program): ?>
        <a class="premium-program" href="classes.php?category=<?= urlencode($program['name']) ?>">
          <img src="assets/img/<?= h($program['filename']) ?>" alt="<?= h($program['name']) ?> fitness training" loading="lazy">
          <span class="program-tint"></span>
          <span class="premium-program-copy"><span class="mini-number">0<?= (int)$i + 1 ?></span><strong><?= h($program['name']) ?></strong><small><?= h($program['frequency']) ?></small></span>
          <span class="premium-program-arrow" aria-hidden="true">↗</span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="premium-benefits">
  <div class="container premium-benefits-grid">
    <div><span class="benefit-symbol" aria-hidden="true">▥</span><div><strong>Modern Equipment</strong><span>Quality, well-maintained training spaces.</span></div></div>
    <div><span class="benefit-symbol" aria-hidden="true">♙</span><div><strong>Expert Trainers</strong><span>Guidance for every level and goal.</span></div></div>
    <div><span class="benefit-symbol" aria-hidden="true">▦</span><div><strong>Variety of Classes</strong><span>From strength to boxing and mobility.</span></div></div>
    <div><span class="benefit-symbol" aria-hidden="true">♧</span><div><strong>Member Support</strong><span>A training community that has your back.</span></div></div>
  </div>
</section>

<section class="premium-section premium-schedule">
  <div class="container">
    <div class="premium-section-header"><div><p class="gold-overline">03 / YOUR NEXT SESSION</p><h2>COMING UP <em>THIS WEEK</em></h2></div><a class="premium-arrow-link" href="classes.php">Complete timetable <span aria-hidden="true">↗</span></a></div>
    <?php if ($classes): ?>
    <div class="premium-session-grid">
      <?php foreach ($classes as $cl): ?>
      <article class="premium-session-card">
        <div class="session-cover"><img src="<?= h(class_photo($cl['category'])) ?>" alt="<?= h($cl['category']) ?> training session" loading="lazy"><span class="session-chip"><?= h($cl['category']) ?></span></div>
        <div class="session-detail"><p class="session-date"><?= date_fmt($cl['starts_at']) ?> • <?= time_fmt($cl['starts_at']) ?></p><h3><?= h($cl['title']) ?></h3><p class="session-coach">Coach <?= h($cl['trainer_name']) ?></p><div class="session-bottom"><span><?= (int)$cl['duration_minutes'] ?> MIN · <?= max(0, (int)$cl['capacity']-(int)$cl['booked']) ?> SPOTS LEFT</span><a href="class.php?id=<?= (int)$cl['id'] ?>" aria-label="View <?= h($cl['title']) ?> session">↗</a></div></div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php else: ?><div class="premium-empty"><h3>New classes coming soon.</h3><p>Check back for the next group sessions.</p><a class="btn btn-gold" href="classes.php">See all classes</a></div><?php endif; ?>
  </div>
</section>

<section class="premium-story">
  <div class="premium-story-photo"><img src="assets/img/team-photo.jpg" alt="Strength training in the IRONFIT gym" loading="lazy"></div>
  <div class="premium-story-copy"><p class="gold-overline">04 / WHY IRONFIT</p><h2>YOUR GOALS.<br><em>OUR MISSION.</em></h2><p>We believe training should feel challenging, welcoming, and rewarding. Whether this is your first week or your hundredth, there is room for you here.</p><div class="story-facts"><div><strong>05</strong><small>TRAINING STYLES</small></div><div><strong>04</strong><small>COACHES</small></div><div><strong>01</strong><small>COMMUNITY</small></div></div><a href="about.php" class="btn btn-outline">Discover our story ↗</a></div>
</section>

<section class="premium-final-cta"><div class="container premium-final-flex"><div><p class="gold-overline">THE NEXT REP IS YOURS</p><h2>READY TO <em>GET STRONGER?</em></h2><p>Your training starts with one decision.</p></div><a class="btn btn-gold btn-lg" href="register.php">Join IRONFIT today <span aria-hidden="true">↗</span></a></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
