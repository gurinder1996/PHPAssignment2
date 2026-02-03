<?php
// manage products page - connects to db and displays all products
require __DIR__ . '/../../db/database.php';

// get all products from database
$sql = "SELECT productCode, name, version, releaseDate FROM products";
$products = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../header.php';
?>

<h2 class="mb-3">Product List</h2>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Product Code</th>
            <th>Name</th>
            <th>Version</th>
            <th>Release Date</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= htmlspecialchars($product['productCode']) ?></td>
                <td><?= htmlspecialchars($product['name']) ?></td>
                <td><?= htmlspecialchars($product['version']) ?></td>
                <td>
                    <?= date('Y-m-d', strtotime($product['releaseDate'])) ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- add product link for later -->
<a href="index.php" class="btn btn-secondary">Home</a>

<?php include __DIR__ . '/../footer.php'; ?>
