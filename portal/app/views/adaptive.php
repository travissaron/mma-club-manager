<?php /** @var array $adaptiveDescs */ ?>
<?php $meta = $adaptiveDescs['meta'] ?? []; $pathways = $adaptiveDescs['pathways'] ?? []; ?>
<section class="page-head">
  <div class="eyebrow">Adaptive MMA · Inclusive Gym</div>
  <h1><?= e($meta['title'] ?? 'Adaptive & Inclusive MMA Training Guidelines') ?></h1>
  <p class="lede"><?= e($meta['note'] ?? '') ?></p>
</section>

<div class="stack" style="display:grid; gap:16px;">
  <?php foreach ($pathways as $p): ?>
    <article class="card">
      <h2><?= e($p['title']) ?></h2>
      <p class="muted"><?= e($p['summary']) ?></p>
      <div class="grid-2" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:12px; margin-top:12px;">
        <div>
          <strong>Striking &amp; Wrestling</strong>
          <p class="small"><?= e($p['striking_wrestling']) ?></p>
        </div>
        <div>
          <strong>Ground &amp; Conditioning</strong>
          <p class="small"><?= e($p['ground_camp']) ?></p>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
</div>
