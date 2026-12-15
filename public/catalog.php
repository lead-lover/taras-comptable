<?php
require __DIR__ . '/../src/db.php';
$dao = new CatalogItemsDAO($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $dao->delete($_POST['delete']);
    } else {
        $item = new Catalog_Items(
            $_POST['id'] ?: null,
            $_POST['title'],
            isset($_POST['is_available']),
            new DateTimeImmutable(),
            array_values(array_filter(array_map('trim', explode(',', $_POST['tags'])))),
            new Pricing((float)$_POST['base_price'], (float)$_POST['discount_rate'])
        );
        $item->getId() ? $dao->update($item) : $dao->create($item);
    }
    header('Location: catalog.php');
    exit;
}

$edit = isset($_GET['id']) ? $dao->findByID($_GET['id']) : null;
$items = $dao->findAll();

require __DIR__ . '/../src/header.php';
?>
<h1 class="h3 mb-3">Catalog</h1>

<form method="post" class="row g-2 mb-4">
    <input type="hidden" name="id" value="<?= e($edit?->getId()) ?>">
    <div class="col-md-4">
        <label class="form-label">Title</label>
        <input class="form-control" name="title" value="<?= e($edit?->getTitle()) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Base price (€)</label>
        <input class="form-control" type="number" step="0.01" name="base_price" value="<?= $edit?->getPricing()->getBasePrice() ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Discount (%)</label>
        <input class="form-control" type="number" step="0.01" name="discount_rate" value="<?= $edit ? $edit->getPricing()->getDiscountRate() : 0 ?>" required>
    </div>
    <div class="col-md-8">
        <label class="form-label">Tags (comma separated)</label>
        <input class="form-control" name="tags" value="<?= e($edit ? implode(', ', $edit->getTags()) : '') ?>">
    </div>
    <div class="col-12 form-check ms-1">
        <input class="form-check-input" type="checkbox" name="is_available" id="is_available" <?= !$edit || $edit->isAvailable() ? 'checked' : '' ?>>
        <label class="form-check-label" for="is_available">Available</label>
    </div>
    <div class="col-12">
        <button class="btn btn-primary"><?= $edit ? 'Update' : 'Add' ?></button>
        <?php if ($edit): ?><a class="btn btn-link" href="catalog.php">Cancel</a><?php endif ?>
    </div>
</form>

<table class="table table-sm table-striped align-middle">
    <thead>
    <tr><th>Title</th><th>Available</th><th>Price</th><th>Discount</th><th>Tags</th><th>Updated at</th><th></th></tr>
    </thead>
    <tbody>
    <?php foreach ($items as $i): ?>
        <tr>
            <td><?= e($i->getTitle()) ?></td>
            <td><?= $i->isAvailable() ? 'Yes' : 'No' ?></td>
            <td><?= number_format($i->getPricing()->getBasePrice(), 2) ?> €</td>
            <td><?= $i->getPricing()->getDiscountRate() ?> %</td>
            <td><?= e(implode(', ', $i->getTags())) ?></td>
            <td><?= $i->getUpdatedAt()->format('Y-m-d H:i') ?></td>
            <td class="text-end text-nowrap">
                <a class="btn btn-sm btn-outline-secondary" href="?id=<?= $i->getId() ?>">Edit</a>
                <form method="post" class="d-inline">
                    <button class="btn btn-sm btn-outline-danger" name="delete" value="<?= $i->getId() ?>">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
<?php require __DIR__ . '/../src/footer.php'; ?>
