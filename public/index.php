<?php
require_once __DIR__ . '/../inc/db.php';

$sql = "SELECT * FROM clients";
$stmt = $pdo->query($sql);
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness CRM</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Clients</h1>   
    </header>

    <div class="top-bar">
        <a href="add_client.php"><button class="btn btn-add">➕ Add</button></a>
    </div>

    <table border="1">
        <thead>
            <tr>
                <th>Name</th>
                <th>Contact</th>
                <th>Goal</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clients as $client): ?>
            <tr>
                <td><?= htmlspecialchars($client['name']) ?></td>
                <td><?= htmlspecialchars($client['contact']) ?></td>
                <td><?= htmlspecialchars($client['goal']) ?></td>
                <td><?= htmlspecialchars($client['created_at']) ?></td>
                <td class="actions">
                    <a href="edit_client.php?id=<?= $client['id'] ?>"><button class="btn">⚙️ Edit</button></a>
                    <a href="add_report.php?id=<?= $client['id'] ?>"><button class="btn">Report</button></a>
                    <a href="delete_client.php?id=<?= $client['id'] ?>" onclick="return confirm('Delete client?');"><button class="btn btn-danger">❌ Delete</button></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>