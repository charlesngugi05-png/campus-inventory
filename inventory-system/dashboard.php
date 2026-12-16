<?php
require __DIR__ . '/includes.php'; require_login();
$st = $pdo->query("SELECT COUNT(*) total, SUM(status='available') avail, SUM(status='on_loan') loaned FROM equipment")->fetch();
$total = (int)$st['total']; $avail = (int)$st['avail']; $loaned = (int)$st['loaned'];
$od = (int)$pdo->query('SELECT COUNT(*) FROM loans WHERE returned_on IS NULL AND due_on < CURDATE()')->fetchColumn();
$ontime = max(0, $loaned - $od);
$pct = fn($n) => $total ? round($n / $total * 100, 1) : 0;
$late = $pdo->query("SELECT l.borrower, l.due_on, e.asset_tag, e.name, DATEDIFF(CURDATE(), l.due_on) d
    FROM loans l JOIN equipment e ON e.id = l.equipment_id
    WHERE l.returned_on IS NULL AND l.due_on < CURDATE() ORDER BY l.due_on LIMIT 5")->fetchAll();
$soon = $pdo->query("SELECT l.borrower, l.due_on, e.asset_tag, e.name, DATEDIFF(l.due_on, CURDATE()) d
    FROM loans l JOIN equipment e ON e.id = l.equipment_id
    WHERE l.returned_on IS NULL AND l.due_on >= CURDATE() AND l.due_on <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
    ORDER BY l.due_on LIMIT 5")->fetchAll();
$cats = $pdo->query('SELECT category, COUNT(*) c FROM equipment GROUP BY category ORDER BY c DESC LIMIT 8')->fetchAll();
$recent = $pdo->query('SELECT l.borrower, l.loaned_on, l.returned_on, e.asset_tag, e.name
    FROM loans l JOIN equipment e ON e.id = l.equipment_id ORDER BY l.id DESC LIMIT 5')->fetchAll();
$h = (int)date('G'); $greet = $h < 12 ? 'Good morning' : ($h < 17 ? 'Good afternoon' : 'Good evening');
layout_start('Dashboard', 'dashboard'); ?>
<div class="welcome">
  <p><?= $greet ?>, <b><?= e($_SESSION['uname']) ?></b>. Here is your equipment at a glance.</p>
  <div class="wbtns"><a class="btn" href="loans.php#checkout"><?= icon('swap') ?>Check out an item</a><a class="btn dark" href="equipment.php#add"><?= icon('plus') ?>Add equipment</a></div>
</div>
<section class="band" aria-label="Summary">
  <div class="bigno"><span class="big"><?= $total ?></span><span class="bigl">items in the register</span></div>
  <div>
    <div class="seg" role="img" aria-label="<?= $avail ?> available, <?= $ontime ?> on loan, <?= $od ?> overdue">
      <?php if ($total): ?><i class="a" style="width:<?= $pct($avail) ?>%"></i><i class="o" style="width:<?= $pct($ontime) ?>%"></i><i class="d" style="width:<?= $pct($od) ?>%"></i><?php endif; ?>
    </div>
    <ul class="legend">
      <li><i class="a"></i><b><?= $avail ?></b> available</li>
      <li><i class="o"></i><b><?= $ontime ?></b> on loan</li>
      <li><i class="d"></i><b><?= $od ?></b> overdue</li>
    </ul>
  </div>
</section>
<div class="cols even">
  <div class="card"><div class="row"><h2>Needs attention</h2><a class="more" href="loans.php">All loans →</a></div>
    <?php if (!$late): ?><p class="muted">Nothing is overdue. Nice work.</p><?php endif; ?>
    <ul class="att"><?php foreach ($late as $o): ?><li><span class="dayb"><b><?= (int)$o['d'] ?></b><small>day<?= $o['d'] == 1 ? '' : 's' ?> late</small></span><div><b><?= e($o['asset_tag'] . ' · ' . $o['name']) ?></b><small><?= e($o['borrower']) ?> · was due <?= e($o['due_on']) ?></small></div></li><?php endforeach; ?></ul></div>
  <div class="card"><h2>Due this week</h2>
    <?php if (!$soon): ?><p class="muted">No returns are due in the next 7 days.</p><?php endif; ?>
    <ul class="att"><?php foreach ($soon as $o): ?><li><span class="dayb soon"><b><?= (int)$o['d'] ?></b><small><?= $o['d'] == 1 ? 'day' : 'days' ?> left</small></span><div><b><?= e($o['asset_tag'] . ' · ' . $o['name']) ?></b><small><?= e($o['borrower']) ?> · due <?= e($o['due_on']) ?></small></div></li><?php endforeach; ?></ul></div>
</div>
<div class="cols">
  <div class="card"><h2>The shelf</h2><p class="muted tight">Each square is one item. Items are grouped by category.</p>
    <?php if (!$cats): ?><p class="muted">No equipment yet.</p><?php endif; ?>
    <div class="shelf"><?php foreach ($cats as $c): ?><div class="tile"><span class="tn"><?= e($c['category']) ?></span><b><?= (int)$c['c'] ?></b><div class="crates"><?php for ($i = 0; $i < min((int)$c['c'], 12); $i++): ?><i></i><?php endfor; ?></div></div><?php endforeach; ?></div></div>
  <div class="card"><h2>Recent activity</h2>
    <?php if (!$recent): ?><p class="muted">No loans yet.</p><?php endif; ?>
    <ul class="feed"><?php foreach ($recent as $r): ?><li><span class="dot <?= $r['returned_on'] ? '' : 'out' ?>"></span><div><b><?= e($r['asset_tag'] . ' · ' . $r['name']) ?></b><small><?= $r['returned_on'] ? 'Returned by ' : 'Loaned to ' ?><?= e($r['borrower']) ?> · <?= e($r['returned_on'] ?: $r['loaned_on']) ?></small></div></li><?php endforeach; ?></ul></div>
</div>
<?php layout_end();
