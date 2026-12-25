<?php
/**
 * Public Landing Page & Syllabus Overview — MMA Gym Manager (Whitelabel)
 */
declare(strict_types=1);

define('ROOT_LANDING', true);
require __DIR__ . '/portal/app/bootstrap.php';

$clubName = club_setting('club_name', 'Your MMA Academy');
$clubKanji = club_setting('club_kanji', 'MMA');
$accentColor = club_setting('accent_color', '#1B2A4A');
?><!DOCTYPE html>
<html lang="en-AU">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($clubName) ?> — MMA Curriculum &amp; Fight Camp Portal</title>
  <meta name="description" content="<?= e($clubName) ?> Mixed Martial Arts 4-phase skills matrix (Striking, Wrestling, Cage Clinch, Ground), fight camp logs, bout records, and kiosk attendance.">
  <link rel="icon" href="<?= e(club_image('emblem')) ?>?v=<?= APP_VERSION ?>" sizes="any">
  <meta name="theme-color" content="<?= e($accentColor) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Noto+Serif+JP:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('style.css')) ?>?v=<?= APP_VERSION ?>">
  <?php if ($accentColor !== '#1B2A4A'): ?>
  <style>:root { --accent: <?= e($accentColor) ?>; }</style>
  <?php endif; ?>
  <style>
    .landing-hero { display: grid; grid-template-columns: 1.25fr 1fr; gap: 40px; align-items: center; padding: 30px 0 50px; border-bottom: 1px solid var(--border); margin-bottom: 40px; }
    .landing-poster { border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; border: 1px solid var(--border); }
    .landing-poster img { width: 100%; height: auto; display: block; }
    .feature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; margin: 30px 0 48px; }
    .feature-box { background: var(--surface-2); border: 1px solid var(--border); border-radius: var(--radius); padding: 24px; box-shadow: var(--shadow); }
    .feature-box h3 { display: flex; align-items: center; gap: 10px; font-size: 19px; margin-bottom: 10px; }
    .prose-section { max-width: 820px; margin: 0 auto 48px; }
    .prose-section h2 { font-size: 26px; margin-top: 36px; margin-bottom: 14px; color: var(--accent); }
    .prose-section ul { padding-left: 24px; color: var(--text-2); }
    .prose-section li { margin: 8px 0; }
    .prose-section li strong { color: var(--text-1); }
    @media (max-width: 820px) { .landing-hero { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
<a href="#main-content" class="skip-link">Skip to main content</a>

<header class="topbar" role="banner">
  <div class="topbar-brand">
    <a class="wordmark" href="./">
      <span class="kanji-mark"><?= e($clubKanji) ?></span>
      <span><?= e(club_setting('club_wordmark_main', 'MMA')) ?><span class="dot">.</span><span class="sub"><?= e(club_setting('club_wordmark_sub', 'Academy')) ?></span></span>
    </a>
    <span class="club-badge"><?= e(club_setting('club_badge', $clubName)) ?></span>
  </div>
  <nav>
    <a href="#pillars">Pillars</a>
    <a href="#curriculum">4-Phase Matrix</a>
    <a href="<?= e(url('/documents')) ?>">Documents</a>
    <a href="<?= e(url('/login')) ?>" class="btn primary">Fighter Sign In &rarr;</a>
  </nav>
</header>

<main id="main-content" role="main" tabindex="-1">
<section id="pillars" class="motto-showcase">
  <div class="motto-card">
    <div class="motto-kanji">Integrate</div>
    <div class="motto-romaji">Seamless Range Flow</div>
    <div class="motto-trans">Striking · Wrestling · Cage · Ground</div>
    <div class="motto-sub">Connect all four phases smoothly</div>
  </div>
  <div class="motto-card">
    <div class="motto-kanji">Smart Work</div>
    <div class="motto-romaji">Longevity First</div>
    <div class="motto-trans">Technical Sparring &amp; Safe Weight</div>
    <div class="motto-sub">Protect your brain and training partners</div>
  </div>
  <div class="motto-card motto-fukuda">
    <div class="motto-kanji">Respect</div>
    <div class="motto-romaji">The Tap &amp; Ref</div>
    <div class="motto-trans">Preparedness Under Pressure</div>
    <div class="motto-sub">Leave the ego off the mat</div>
  </div>
</section>

<section class="landing-hero">
  <div>
    <div class="eyebrow"><?= e(club_setting('hero_eyebrow', 'Mixed Martial Arts · 4-Phase Curriculum & Camp Portal')) ?></div>
    <h1><?= e(club_setting('hero_headline', 'Striking, Wrestling, Cage & Ground — Unified.')) ?></h1>
    <p class="lede"><?= e(club_setting('hero_lede', 'An independent, English-first 4-phase skills matrix, fight camp & weight log, amateur/pro bout record, and kiosk portal for MMA gyms.')) ?></p>
    <p>
      <a href="<?= e(url('/login')) ?>" class="btn primary" style="padding: 12px 22px; font-size: 16px;">Enter Gym Portal &rarr;</a>
      <a href="<?= e(url('/store')) ?>" class="btn" style="padding: 12px 22px; font-size: 16px;">Pro Shop</a>
      <a href="<?= e(url('/kiosk')) ?>" class="btn" style="padding: 12px 22px; font-size: 16px;">Mat Kiosk</a>
    </p>
  </div>
  <div class="landing-poster">
    <img src="<?= e(club_image('poster')) ?>?v=<?= APP_VERSION ?>" alt="<?= e($clubName) ?> Hero Image" loading="lazy">
  </div>
</section>

<section class="feature-grid">
  <div class="feature-box">
    <h3>🥊 4-Phase MMA Matrix</h3>
    <p>Track progression across Range Striking, Wrestling/Takedowns, Cage Clinch &amp; Wall-Work, and Ground &amp; Pound / Submissions.</p>
  </div>
  <div class="feature-box">
    <h3>⚖️ Fight Camp &amp; Weight Tracking</h3>
    <p>Log 6–8 week camp conditioning, sparring load, walk-around weight, and medical/commission compliance documents.</p>
  </div>
  <div class="feature-box">
    <h3>🏆 Amateur &amp; Pro Bout Records</h3>
    <p>Record Unified Rules bouts from Strawweight (-52.2 kg) to Heavyweight (-120.2 kg) across Juniors, Cadets, Seniors, and Veterans.</p>
  </div>
  <div class="feature-box">
    <h3>♿ Adaptive MMA &amp; Coach Seals</h3>
    <p>Includes inclusive Adaptive MMA guidelines and coach-verified QR level certificates.</p>
  </div>
</section>

<section id="curriculum" class="prose-section">
  <h2>Level 1–5 Curriculum &amp; Divisions</h2>
  <ul>
    <li><strong>Level 1 – Level 2 (Foundations)</strong>: Guard/stance, basic boxing &amp; low kicks, sprawl/whizzer defence, and bottom survival.</li>
    <li><strong>Level 3 – Level 4 (Intermediate / Amateur)</strong>: Takedown feints, cage clinch wall-walks, top ground-and-pound, and submission chains.</li>
    <li><strong>Level 5 (Advanced / Fight Team)</strong>: Full 4-phase integration, 6–8 week fight camp readiness, and coaching leadership.</li>
  </ul>
</section>
</main>

<footer class="site-footer" role="contentinfo">
  <div class="footer-legal">
    <div class="footer-hanko">
      <img src="<?= e(club_image('kakuin')) ?>?v=<?= APP_VERSION ?>" alt="<?= e($clubName) ?> Gym Seal" width="46" height="46" class="hanko-seal-stamp" loading="lazy">
      <span><?= e(club_setting('kakuin_label', 'Official Gym Seal · MMA')) ?></span>
    </div>
    <span><?= e($clubName) ?> · <?= e(club_setting('footer_note')) ?> · <a href="<?= e(url('/verify')) ?>">Verify a Certificate</a></span>
    <span style="margin-left:auto; font-weight:500;">MMA Gym Manager v<?= e(APP_VERSION) ?></span>
  </div>
</footer>
</body>
</html>
