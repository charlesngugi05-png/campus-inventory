<?php
require __DIR__ . '/includes.php'; require_login();
$msg = $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $act = $_POST['action'] ?? '';
    if ($act === 'add') {
        $tag = trim($_POST['asset_tag'] ?? ''); $name = trim($_POST['name'] ?? '');
        $cat = trim($_POST['category'] ?? '');  $loc  = trim($_POST['location'] ?? '');
        if ($tag === '' || $name === '' || $cat === '') $err = 'Asset tag, name and category are required.';
        else {
            try {
                $pdo->prepare('INSERT INTO equipment (asset_tag, name, category, location) VALUES (?, ?, ?, ?)')->execute([$tag, $name, $cat, $loc]);
                $msg = 'Equipment added.';
            } catch (PDOException $ex) { $err = $ex->getCode() === '23000' ? 'That asset tag already exists.' : 'Could not save the item.'; }
        }
    } elseif ($act === 'delete') {
        $s = $pdo->prepare("DELETE FROM equipment WHERE id = ? AND status <> 'on_loan'");
        $s->execute([(int)($_POST['id'] ?? 0)]);
        $msg = $s->rowCount() ? 'Equipment removed.' : 'Items that are on loan can’t be removed.';
    }
}
$q = trim($_GET['q'] ?? ''); $like = "%$q%";
$s = $pdo->prepare('SELECT * FROM equipment WHERE name LIKE ? OR asset_tag LIKE ? OR category LIKE ? ORDER BY name');
$s->execute([$like, $like, $like]); $items = $s->fetchAll();
$st = $pdo->query("SELECT COUNT(*) total, SUM(status='available') avail, SUM(status='on_loan') loaned FROM equipment")->fetch();
$overdue = (int)$pdo->query('SELECT COUNT(*) FROM loans WHERE returned_on IS NULL AND due_on < CURDATE()')->fetchColumn();
head('Equipment'); ?>
<h1>Equipment</h1>
<?php if ($msg): ?><p class="alert ok"><?= e($msg) ?></p><?php endif; ?>
<?php if ($err): ?><p class="alert err"><?= e($err) ?></p><?php endif; ?>
<div class="stats">
  <div><b><?= (int)$st['total'] ?></b><span>Total items</span></div>
  <div><b><?= (int)$st['avail'] ?></b><span>Available</span></div>
  <div><b><?= (int)$st['loaned'] ?></b><span>On loan</span></div>
  <div class="<?= $overdue ? 'warn' : '' ?>"><b><?= $overdue ?></b><span>Overdue</span></div>
</div>
<div class="card"><h2>Add equipment</h2>
<form method="post" class="grid"><?= csrf_field() ?><input type="hidden" name="action" value="add">
<label>Asset tag<input name="asset_tag" placeholder="LAP-003" required></label>
<label>Name<input name="name" placeholder="Lenovo ThinkPad" required></label>
<label>Category<input name="category" placeholder="Laptop" required></label>
<label>Location<input name="location" placeholder="Store room"></label>
<button>Add item</button></form></div>
<div class="card"><div class="row"><h2>All equipment</h2>
<form method="get" class="search"><input name="q" value="<?= e($q) ?>" placeholder="Search name, tag or category"><button>Search</button></form></div>
<div class="scroll"><table><thead><tr><th>Tag</th><th>Name</th><th>Category</th><th>Location</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($items as $i): ?>
<tr><td><?= e($i['asset_tag']) ?></td><td><?= e($i['name']) ?></td><td><?= e($i['category']) ?></td><td><?= e($i['location']) ?></td>
<td><span class="pill <?= $i['status'] ?>"><?= $i['status'] === 'available' ? 'Available' : 'On loan' ?></span></td>
<td><?php if ($i['status'] === 'available'): ?><form method="post" onsubmit="return confirm('Remove this item?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$i['id'] ?>"><button class="link">Remove</button></form><?php endif; ?></td></tr>
<?php endforeach; if (!$items): ?><tr><td colspan="6" class="muted">Nothing found.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php foot();
