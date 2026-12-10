<?php
require __DIR__ . '/../src/db.php';
$dao = new AccessEventsDAO($db);
$points = [];
foreach ((new PointsDAO($db))->findAll() as $p) {
    $points[$p->getId()] = $p->getName();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $dao->delete($dao->getById($_POST['delete']));
    } else {
        $event = new AccessEvent(
            $_POST['id'] ?: null,
            $_POST['source_type'],
            $_POST['device_id'],
            $_POST['point_id'],
            new DateTimeImmutable($_POST['scanned_at']),
            isset($_POST['is_valid_entry']),
            new Metrics(
                $_POST['ticket_type'] ?: null,
                $_POST['is_a_child'] === '' ? null : (bool)$_POST['is_a_child'],
                $_POST['confidence_score'] === '' ? null : (float)$_POST['confidence_score']
            )
        );
        $event->getId() ? $dao->update($event) : $dao->create($event);
    }
    header('Location: events.php');
    exit;
}

$edit = isset($_GET['id']) ? $dao->getById($_GET['id']) : null;
$events = $dao->getAll();

require __DIR__ . '/../src/header.php';
?>
<h1 class="h3 mb-3">Access events</h1>

<form method="post" class="row g-2 mb-4">
    <input type="hidden" name="id" value="<?= e($edit?->getId()) ?>">
    <div class="col-md-4">
        <label class="form-label">Source</label>
        <select class="form-select" name="source_type">
            <?php foreach (['turnstile', 'camera'] as $source): ?>
                <option <?= $edit?->getSourceType() === $source ? 'selected' : '' ?>><?= $source ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Device</label>
        <input class="form-control" name="device_id" value="<?= e($edit?->getDeviceId()) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Point</label>
        <select class="form-select" name="point_id">
            <?php foreach ($points as $id => $name): ?>
                <option value="<?= $id ?>" <?= $edit?->getPointId() === $id ? 'selected' : '' ?>><?= e($name) ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Scanned at</label>
        <input class="form-control" type="datetime-local" name="scanned_at" value="<?= $edit?->getScannedAt()->format('Y-m-d\TH:i') ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Ticket type</label>
        <select class="form-select" name="ticket_type">
            <option value="">-</option>
            <?php foreach (['adult', 'child', 'family'] as $ticket): ?>
                <option <?= $edit?->getMetrics()->getTicketType() === $ticket ? 'selected' : '' ?>><?= $ticket ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Confidence score</label>
        <input class="form-control" type="number" step="0.0001" min="0" max="1" name="confidence_score" value="<?= $edit?->getMetrics()->getConfidenceScore() ?>">
    </div>
    <div class="col-md-4">
        <label class="form-label">Child</label>
        <select class="form-select" name="is_a_child">
            <option value="">-</option>
            <option value="1" <?= $edit?->getMetrics()->getIsChild() === true ? 'selected' : '' ?>>Yes</option>
            <option value="0" <?= $edit?->getMetrics()->getIsChild() === false ? 'selected' : '' ?>>No</option>
        </select>
    </div>
    <div class="col-12 form-check ms-1">
        <input class="form-check-input" type="checkbox" name="is_valid_entry" id="is_valid_entry" <?= !$edit || $edit->isValidEntry() ? 'checked' : '' ?>>
        <label class="form-check-label" for="is_valid_entry">Valid entry</label>
    </div>
    <div class="col-12">
        <button class="btn btn-primary"><?= $edit ? 'Update' : 'Add' ?></button>
        <?php if ($edit): ?><a class="btn btn-link" href="events.php">Cancel</a><?php endif ?>
    </div>
</form>

<table class="table table-sm table-striped align-middle">
    <thead>
    <tr><th>Scanned at</th><th>Source</th><th>Device</th><th>Point</th><th>Ticket</th><th>Child</th><th>Confidence</th><th>Valid</th><th></th></tr>
    </thead>
    <tbody>
    <?php foreach ($events as $ev): ?>
        <tr>
            <td><?= $ev->getScannedAt()->format('Y-m-d H:i') ?></td>
            <td><?= e($ev->getSourceType()) ?></td>
            <td><?= e($ev->getDeviceId()) ?></td>
            <td><?= e($points[$ev->getPointId()] ?? $ev->getPointId()) ?></td>
            <td><?= e($ev->getMetrics()->getTicketType() ?? '-') ?></td>
            <td><?= match ($ev->getMetrics()->getIsChild()) { true => 'Yes', false => 'No', null => '-' } ?></td>
            <td><?= $ev->getMetrics()->getConfidenceScore() ?? '-' ?></td>
            <td><?= $ev->isValidEntry() ? 'Yes' : 'No' ?></td>
            <td class="text-end text-nowrap">
                <a class="btn btn-sm btn-outline-secondary" href="?id=<?= $ev->getId() ?>">Edit</a>
                <form method="post" class="d-inline">
                    <button class="btn btn-sm btn-outline-danger" name="delete" value="<?= $ev->getId() ?>">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
<?php require __DIR__ . '/../src/footer.php'; ?>
