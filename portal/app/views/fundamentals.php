<?php /** @var array $principles */ ?>
<section class="page-head">
  <div class="eyebrow">MMA Pillars &amp; Gym Safety · MMA</div>
  <h1>MMA Pillars, Sparring Safety &amp; Culture</h1>
  <p class="lede">
    Core principles for integrating striking, wrestling, cage clinch, and ground work safely.
  </p>
</section>

<div class="grid-2" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:16px;">
  <div class="card">
    <h2>Core Pillars</h2>
    <ul style="line-height:1.65;">
      <?php foreach ($principles['pillars'] as $p): ?>
        <li style="margin-bottom:8px;">
          <strong><?= e($p['title']) ?>:</strong> <?= e($p['desc']) ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <div class="card">
    <h2>Gym &amp; Sparring Etiquette</h2>
    <ul style="line-height:1.65;">
      <?php foreach ($principles['etiquette'] as $rule): ?>
        <li style="margin-bottom:8px;"><?= e($rule) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>
