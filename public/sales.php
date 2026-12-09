<?php
require __DIR__ . '/../src/db.php';
$dao = new ReceiptDAO($db);
$pointsDao = new PointsDAO($db);
$points = $pointsDao->findAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $dao->delete($_POST['delete']);
    } else {
        $id = $_POST['id'] ?: null;
        $items = $id ? $dao->findById($id)->getAllItems() : [];
        $point = $pointsDao->findById($_POST['point_id']);
        $sale = new Sale(
            $id,
            $_POST['receipt_number'],
            isset($_POST['is_online']),
            new DateTimeImmutable($_POST['created_at']),
            (int)round($_POST['total'] * 100),
            $items,
            new Point($point->getId(), $point->getName())
        );
        $id ? $dao->update($sale) : $dao->insert($sale);
    }
    header('Location: sales.php');
    exit;
}

$edit = isset($_GET['id']) ? $dao->findById($_GET['id']) : null;
$sales = $dao->findAll();

require __DIR__ . '/../src/header.php';
?>
<h1 class="h3 mb-3">Sales</h1>

<form method="post" class="row g-2 mb-4">
    <input type="hidden" name="id" value="<?= e($edit?->getId()) ?>">
    <div class="col-md-4">
        <label class="form-label">Receipt number</label>
        <input class="form-control" name="receipt_number" value="<?= e($edit?->getReceiptNumber()) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Created at</label>
        <input class="form-control" type="datetime-local" name="created_at" value="<?= $edit?->getCreationDate()->format('Y-m-d\TH:i') ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Total (€)</label>
        <input class="form-control" type="number" step="0.01" name="total" value="<?= $edit ? $edit->getTotalAmountCents() / 100 : '' ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Point</label>
        <select class="form-select" name="point_id" required>
            <?php foreach ($points as $p): ?>
                <option value="<?= $p->getId() ?>" <?= $edit?->getPoint()->getId() === $p->getId() ? 'selected' : '' ?>><?= e($p->getName()) ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <div class="col-12 form-check ms-1">
        <input class="form-check-input" type="checkbox" name="is_online" id="is_online" <?= $edit?->getIsOnline() ? 'checked' : '' ?>>
        <label class="form-check-label" for="is_online">Online</label>
    </div>
    <div class="col-12">
        <button class="btn btn-primary"><?= $edit ? 'Update' : 'Add' ?></button>
        <?php if ($edit): ?><a class="btn btn-link" href="sales.php">Cancel</a><?php endif ?>
    </div>
</form>

<table class="table table-sm table-striped align-middle">
    <thead>
    <tr><th>Receipt</th><th>Date</th><th>Point</th><th>Online</th><th>Items</th><th>Total</th><th></th></tr>
    </thead>
    <tbody>
    <?php foreach ($sales as $s): ?>
        <tr>
            <td><?= e($s->getReceiptNumber()) ?></td>
            <td><?= $s->getCreationDate()->format('Y-m-d H:i') ?></td>
            <td><?= e($s->getPoint()->getName()) ?></td>
            <td><?= $s->getIsOnline() ? 'Yes' : 'No' ?></td>
            <td>
                <?php foreach ($s->getAllItems() as $i): ?>
                    <?= $i->getQuantity() ?> × <?= e($i->getLabel()) ?><br>
                <?php endforeach ?>
            </td>
            <td><?= number_format($s->getTotalAmountCents() / 100, 2) ?> €</td>
            <td class="text-end text-nowrap">
                <a class="btn btn-sm btn-outline-secondary" href="?id=<?= $s->getId() ?>">Edit</a>
                <form method="post" class="d-inline">
                    <button class="btn btn-sm btn-outline-danger" name="delete" value="<?= $s->getId() ?>">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
<?php require __DIR__ . '/../src/footer.php'; ?>
