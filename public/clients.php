<?php
require __DIR__ . '/../src/db.php';
$dao = new ClientsDAO($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $dao->delete($_POST['delete']);
    } else {
        $id = $_POST['id'] ?: null;
        $rewards = $id ? $dao->findById($id)->getLoyaltyCard()->getRecentRewards() : [];
        $client = new Client(
            $id,
            $_POST['first_name'],
            $_POST['last_name'],
            new DateTimeImmutable($_POST['birth_date']),
            isset($_POST['is_vip']),
            (float)$_POST['total_spent'],
            new Loyalty_card($_POST['card_number'], (int)$_POST['points_balance'], $rewards)
        );
        $id ? $dao->update($client) : $dao->create($client);
    }
    header('Location: clients.php');
    exit;
}

$edit = isset($_GET['id']) ? $dao->findById($_GET['id']) : null;
$clients = $dao->findAll();

require __DIR__ . '/../src/header.php';
?>
<h1 class="h3 mb-3">Clients</h1>

<form method="post" class="row g-2 mb-4">
    <input type="hidden" name="id" value="<?= e($edit?->getId()) ?>">
    <div class="col-md-4">
        <label class="form-label">First name</label>
        <input class="form-control" name="first_name" value="<?= e($edit?->getFirstName()) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Last name</label>
        <input class="form-control" name="last_name" value="<?= e($edit?->getLastName()) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Birth date</label>
        <input class="form-control" type="date" name="birth_date" value="<?= $edit?->getBirthDate()->format('Y-m-d') ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Total spent (€)</label>
        <input class="form-control" type="number" step="0.01" name="total_spent" value="<?= $edit ? $edit->getTotalSpent() : 0 ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Card number</label>
        <input class="form-control" name="card_number" value="<?= e($edit?->getLoyaltyCard()->getCardNumber()) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Points balance</label>
        <input class="form-control" type="number" name="points_balance" value="<?= $edit ? $edit->getLoyaltyCard()->getPointsBalance() : 0 ?>" required>
    </div>
    <div class="col-12 form-check ms-1">
        <input class="form-check-input" type="checkbox" name="is_vip" id="is_vip" <?= $edit?->getIsVip() ? 'checked' : '' ?>>
        <label class="form-check-label" for="is_vip">VIP</label>
    </div>
    <div class="col-12">
        <button class="btn btn-primary"><?= $edit ? 'Update' : 'Add' ?></button>
        <?php if ($edit): ?><a class="btn btn-link" href="clients.php">Cancel</a><?php endif ?>
    </div>
</form>

<table class="table table-sm table-striped align-middle">
    <thead>
    <tr><th>Name</th><th>Birth date</th><th>VIP</th><th>Total spent</th><th>Card</th><th>Points</th><th>Rewards</th><th></th></tr>
    </thead>
    <tbody>
    <?php foreach ($clients as $c): ?>
        <tr>
            <td><?= e($c->getFirstName() . ' ' . $c->getLastName()) ?></td>
            <td><?= $c->getBirthDate()->format('Y-m-d') ?></td>
            <td><?= $c->getIsVip() ? 'Yes' : 'No' ?></td>
            <td><?= number_format($c->getTotalSpent(), 2) ?> €</td>
            <td><?= e($c->getLoyaltyCard()->getCardNumber()) ?></td>
            <td><?= $c->getLoyaltyCard()->getPointsBalance() ?></td>
            <td>
                <?php foreach ($c->getLoyaltyCard()->getRecentRewards() as $r): ?>
                    <?= e($r->getRewardName()) ?> (<?= $r->getClaimedAt()->format('Y-m-d') ?>)<br>
                <?php endforeach ?>
            </td>
            <td class="text-end text-nowrap">
                <a class="btn btn-sm btn-outline-secondary" href="?id=<?= $c->getId() ?>">Edit</a>
                <form method="post" class="d-inline">
                    <button class="btn btn-sm btn-outline-danger" name="delete" value="<?= $c->getId() ?>">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
<?php require __DIR__ . '/../src/footer.php'; ?>
