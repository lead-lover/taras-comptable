<?php
require __DIR__ . '/../src/db.php';

$pages = [
    'points.php' => ['Points', count((new PointsDAO($db))->findAll())],
    'catalog.php' => ['Catalog', count((new CatalogItemsDAO($db))->findAll())],
    'clients.php' => ['Clients', count((new ClientsDAO($db))->findAll())],
    'sales.php' => ['Sales', count((new ReceiptDAO($db))->findAll())],
    'events.php' => ['Access events', count((new AccessEventsDAO($db))->getAll())],
    'reports.php' => ['Daily reports', count((new DailyReportsDAO($db))->findAll())],
];

require __DIR__ . '/../src/header.php';
?>
<div class="list-group">
    <?php foreach ($pages as $link => [$title, $count]): ?>
        <a class="list-group-item list-group-item-action d-flex justify-content-between" href="<?= $link ?>">
            <?= $title ?>
            <span class="badge text-bg-secondary"><?= $count ?></span>
        </a>
    <?php endforeach ?>
</div>
<?php require __DIR__ . '/../src/footer.php'; ?>
