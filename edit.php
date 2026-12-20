<?php

require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT
);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT ProductID, ProductName, Price, ProductImage
     FROM Products
     WHERE ProductID = :id'
);

$stmt->execute(['id' => $id]);

$record = $stmt->fetch();

if (!$record) {
    exit('Product not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $del = $pdo->prepare(
            'DELETE FROM Products
             WHERE ProductID = :id'
        );

        $del->execute(['id' => $id]);

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $error = 'This product could not be deleted.';

    }
}

?>

<?php if ($error): ?>

    <p class="error">
        <?= htmlspecialchars($error) ?>
    </p>

<?php endif; ?>

<p>
    Are you sure you want to delete
    <strong>
        <?= htmlspecialchars($record['ProductName']) ?>
    </strong>?
</p>

<form method="post">

    <button type="submit">Yes, Delete</button>

    <a href="index.php">Cancel</a>

</form>