<?php
require_once 'MyModel.php';
require_once 'MyController.php';

$showTable = false;
$records = [];

if (isset($_GET['action']) && $_GET['action'] === 'all') {
    $model = new MyModel();
    $controller = new MyController($model);
    $records = $controller->getAllRecords();
    $showTable = true;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>MVC Demo</title>
    <style>
        table { border-collapse: collapse; width: 60%; margin-top: 20px; }
        th, td { border: 1px solid #555; padding: 8px; text-align: left; }
        th { background-color: #eee; }
    </style>
</head>
<body>
    <h1>Упрощённый MVC</h1>
    <a href="view.php?action=all"><button>All Records</button></a>

    <?php if ($showTable): ?>
        <h2>Результаты</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Size</th>
                <th>Image Path</th>
            </tr>
            <?php foreach ($records as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['size']) ?></td>
                <td><?= htmlspecialchars($row['imagepath']) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>