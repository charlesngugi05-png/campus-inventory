<?php
require __DIR__ . '/includes.php'; require_login();
$msg = $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $act = $_POST['action'] ?? '';
    if ($act === 'checkout') {
        $eid = (int)($_POST['equipment_id'] ?? 0); $who = trim($_POST['borrower'] ?? ''); $due = $_POST['due_on'] ?? '';
        $d = DateTime::createFromFormat('Y-m-d', $due);
        if (!$eid || $who === '' || !$d || $d->format('Y-m-d') !== $due) $err = 'Choose an item, enter the borrower and a valid due date.';
        elseif ($due < date('Y-m-d')) $err = 'The due date can’t be in the past.';
        else {
            $pdo->beginTransaction();   // both changes succeed together, or neither does
            $u = $pdo->prepare("UPDATE equipment SET status = 'on_loan' WHERE id = ? AND status = 'available'"); $u->execute([$eid]);
            if ($u->rowCount() === 1) {
                $pdo->prepare('INSERT INTO loans (equipment_id, borrower, loaned_on, due_on) VALUES (?, ?, CURDATE(), ?)')->execute([$eid, $who, $due]);
                $pdo->commit(); $msg = 'Item checked out.';
            } else { $pdo->rollBack(); $err = 'That item isn’t available.'; }
        }
    } elseif ($act === 'return') {
        $lid = (int)($_POST['loan_id'] ?? 0);
        $pdo->beginTransaction();
        $r = $pdo->prepare('UPDATE loans SET returned_on = CURDATE() WHERE id = ? AND returned_on IS NULL'); $r->execute([$lid]);
        if ($r->rowCount() === 1) {
            $pdo->prepare("UPDATE equipment SET status = 'available' WHERE id = (SELECT equipment_id FROM loans WHERE id = ?)")->execute([$lid]);
            $pdo->commit(); $msg = 'Item returned.';
        } else { $pdo->rollBack(); $err = 'That loan is already closed.'; }
    }
}
$avail = $pdo->query("SELECT id, asset_tag, name FROM equipment WHERE status = 'available' ORDER BY name")->fetchAll();
$open  = $pdo->query('SELECT l.*, e.asset_tag, e.name FROM loans l JOIN equipment e ON e.id = l.equipment_id WHERE l.returned_on IS NULL ORDER BY l.due_on')->fetchAll();
$hist  = $pdo->query('SELECT l.*, e.asset_tag, e.name FROM loans l JOIN equipment e ON e.id = l.equipment_id WHERE l.returned_on IS NOT NULL ORDER BY l.returned_on DESC, l.id DESC LIMIT 10')->fetchAll();
layout_start('Loans', 'loans'); ?>
<?php if ($msg): ?><p class="alert ok"><?= e($msg) ?></p><?php endif; ?>
<?php if ($err): ?><p class="alert err"><?= e($err) ?></p><?php endif; ?>
<div class="card" id="checkout"><h2>Check out an item</h2>
<?php if (!$avail): ?><p class="muted">No items are available right now.</p><?php else: ?>
<form method="post" class="grid"><?= csrf_field() ?><input type="hidden" name="action" value="checkout">
<label>Item<select name="equipment_id" required><option value="">Choose…</option>
<?php foreach ($avail as $a): ?><option value="<?= (int)$a['id'] ?>"><?= e($a['asset_tag'] . ' · ' . $a['name']) ?></option><?php endforeach; ?></select></label>
<label>Borrower<input name="borrower" required></label>
<label>Due back<input type="date" name="due_on" min="<?= date('Y-m-d') ?>" required></label>
<button class="btn">Check out</button></form><?php endif; ?></div>
<div class="card"><h2>Currently on loan</h2><div class="scroll"><table><thead><tr><th>Item</th><th>Borrower</th><th>Loaned</th><th>Due</th><th></th></tr></thead><tbody>
<?php foreach ($open as $o): $late = $o['due_on'] < date('Y-m-d'); ?>
<tr><td><?= e($o['asset_tag'] . ' · ' . $o['name']) ?></td><td><?= e($o['borrower']) ?></td><td><?= e($o['loaned_on']) ?></td>
<td><?= e($o['due_on']) ?> <?php if ($late): ?><span class="pill late">Overdue</span><?php endif; ?></td>
<td><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="return"><input type="hidden" name="loan_id" value="<?= (int)$o['id'] ?>"><button class="link">Mark returned</button></form></td></tr>
<?php endforeach; if (!$open): ?><tr><td colspan="5" class="muted">Nothing is on loan.</td></tr><?php endif; ?>
</tbody></table></div></div>
<div class="card"><h2>Recently returned</h2><div class="scroll"><table><thead><tr><th>Item</th><th>Borrower</th><th>Returned</th></tr></thead><tbody>
<?php foreach ($hist as $h): ?><tr><td><?= e($h['asset_tag'] . ' · ' . $h['name']) ?></td><td><?= e($h['borrower']) ?></td><td><?= e($h['returned_on']) ?></td></tr>
<?php endforeach; if (!$hist): ?><tr><td colspan="3" class="muted">No returns yet.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php layout_end();
