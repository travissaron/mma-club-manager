<?php /** @var array $phases */ ?>
<section class="page-head">
  <div class="eyebrow">4-Phase Matrix · MMA</div>
  <h1>MMA 4-Phase Curriculum — Striking, Wrestling, Clinch &amp; Ground</h1>
  <p class="lede">
    Unified skills matrix connecting range striking, takedowns, cage wall-work, and ground &amp; pound / submissions.
  </p>
</section>

<?php foreach ($phases as $section): ?>
  <div class="card" style="margin-bottom:20px;">
    <h2><?= e($section['title']) ?></h2>
    <div class="table-wrap" style="overflow-x:auto;">
      <table class="data-table" style="width:100%; border-collapse:collapse;">
        <thead>
          <tr>
            <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Skill / System</th>
            <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Details</th>
            <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;">Level</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($section['items'] as $item): ?>
            <tr>
              <td style="padding:10px 12px; border-bottom:1px solid var(--border); font-weight:600;"><?= e($item['name']) ?></td>
              <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><?= e($item['en']) ?></td>
              <td style="padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;"><span class="pill"><?= e($item['grade']) ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endforeach; ?>
