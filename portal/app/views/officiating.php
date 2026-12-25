<?php /** @var array $camp */ ?>
<section class="page-head">
  <div class="eyebrow">Unified Rules &amp; Fight Camp · MMA</div>
  <h1>Unified Rules Scoring, Fight Camp &amp; Divisions</h1>
  <p class="lede">
    10-Point Must judging criteria, amateur/pro differences, fight camp preparation, and age divisions.
  </p>
</section>

<div class="card" style="margin-bottom:20px;">
  <h2>Judging &amp; Fight Camp Standards</h2>
  <div class="table-wrap" style="overflow-x:auto;">
    <table class="data-table" style="width:100%; border-collapse:collapse;">
      <thead>
        <tr>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;">Topic</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Details</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($camp['scoring'] as $row): ?>
          <tr>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); font-weight:600; white-space:nowrap;"><?= e($row['criteria']) ?></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><?= e($row['desc']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card">
  <h2>Age Divisions</h2>
  <p><?= e($camp['divisions']) ?></p>
</div>
