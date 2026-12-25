<?php
/** @var array $user @var array $terms */
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; Terminology &amp; Rules
</div>

<div class="mod-head">
  <div class="eyebrow"><?= e(term('venue')) ?> Vocabulary &amp; Unified Rules</div>
  <h1>Terminology &amp; Rules</h1>
  <p class="lede">
    Essential MMA striking, wrestling, grappling, and Unified Rules terminology.
  </p>
</div>

<div class="panel">
  <div class="search-wrap">
    <input type="text" id="term-search" placeholder="Search terminology (Term, Context, Meaning)..." class="term-search-box">
  </div>

  <div class="throw-table-wrap">
    <table class="throw-table" id="terms-table">
      <thead>
        <tr>
          <th>Term</th>
          <th>Category / Context</th>
          <th>Meaning</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($terms as $t): ?>
        <tr class="term-row">
          <td class="kanji-col bold"><?= e($t['jp']) ?></td>
          <td class="bold"><?= e($t['rom']) ?></td>
          <td><?= e($t['en']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
