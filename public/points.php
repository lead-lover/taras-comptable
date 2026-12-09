<?php
require __DIR__ . '/../src/db.php';
$dao = new PointsDAO($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $dao->delete($_POST['delete']);
    } else {
        $point = new PointOfSale(
            $_POST['id'] ?: null,
            $_POST['name'],
            isset($_POST['is_active']),
            new DateTimeImmutable($_POST['opened_at']),
            (int)$_POST['max_capacity'],
            new Location($_POST['building'], (int)$_POST['floor'], $_POST['zone'])
        );
        $point->getId() ? $dao->update($point) : $dao->insert($point);
    }
    header('Location: points.php');
    exit;
}

$edit = isset($_GET['id']) ? $dao->findById($_GET['id']) : null;
$points = $dao->findAll();

require __DIR__ . '/../src/header.php';
?>
<h1 class="h3 mb-3">Points</h1>

<form method="post" class="row g-2 mb-4">
    <input type="hidden" name="id" value="<?= e($edit?->getId()) ?>">
    <div class="col-md-4">
        <label class="form-label">Name</label>
        <input class="form-control" name="name" value="<?= e($edit?->getName()) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Opened at</label>
        <input class="form-control" type="date" name="opened_at" value="<?= $edit?->getOpenedAt()->format('Y-m-d') ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Max capacity</label>
        <input class="form-control" type="number" name="max_capacity" value="<?= $edit?->getMaxCapacity() ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Building</label>
        <input class="form-control" name="building" value="<?= e($edit?->getLocation()->getBuilding()) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Floor</label>
        <input class="form-control" type="number" name="floor" value="<?= $edit?->getLocation()->getFloor() ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Zone</label>
        <input class="form-control" name="zone" value="<?= e($edit?->getLocation()->getZone()) ?>" required>
    </div>
    <div class="col-12 form-check ms-1">
        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" <?= !$edit || $edit->getIsActive() ? 'checked' : '' ?>>
        <label class="form-check-label" for="is_active">Active</label>
    </div>
    <div class="col-12">
        <button class="btn btn-primary"><?= $edit ? 'Update' : 'Add' ?></button>
        <?php if ($edit): ?><a class="btn btn-link" href="points.php">Cancel</a><?php endif ?>
    </div>
</form>

<table class="table table-sm table-striped align-middle">
    <thead>
    <tr><th>Name</th><th>Active</th><th>Opened at</th><th>Capacity</th><th>Location</th><th></th></tr>
    </thead>
    <tbody>
    <?php foreach ($points as $p): ?>
        <tr>
            <td><?= e($p->getName()) ?></td>
            <td><?= $p->getIsActive() ? 'Yes' : 'No' ?></td>
            <td><?= $p->getOpenedAt()->format('Y-m-d') ?></td>
            <td><?= $p->getMaxCapacity() ?></td>
            <td><?= e($p->getLocation()->getBuilding()) ?>, floor <?= $p->getLocation()->getFloor() ?>, <?= e($p->getLocation()->getZone()) ?></td>
            <td class="text-end text-nowrap">
                <a class="btn btn-sm btn-outline-secondary" href="?id=<?= $p->getId() ?>">Edit</a>
                <form method="post" class="d-inline">
                    <button class="btn btn-sm btn-outline-danger" name="delete" value="<?= $p->getId() ?>">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
<?php require __DIR__ . '/../src/footer.php'; ?>
