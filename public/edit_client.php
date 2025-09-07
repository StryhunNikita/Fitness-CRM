<?php
require_once __DIR__ . '/../inc/db.php';

if (!isset($_GET['id'])) {
    die("Client found.");
}

$client_id = $_GET['id'];

$sql = "SELECT * FROM clients WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $client_id]);
$client = $stmt->fetch();

if (!$client) {
    die("Client not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $goal = $_POST['goal'];
    $notes = $_POST['notes'];

    $sql = "UPDATE clients SET name = :name, contact = :contact, goal = :goal, notes = :notes WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':contact' => $contact,
        ':goal' => $goal,
        ':notes' => $notes,
        ':id' => $client_id
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit client</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Edit client</h1>
    </header>

    <div class="form-container">
        <form action="#" method="post">
            <div class="form=block">
                <label>Client name:</label><br>
                <input type="text" name="name" value="<?= htmlspecialchars($client['name']) ?>"><br><br>
            </div>

            <div class="form-block">
                <label>Contact:</label><br>
                <input type="text" name="contact" value="<?= htmlspecialchars($client['contact']) ?>"><br><br>
            </div>

            <div class="form-block">
                <label>Client's goal:</label><br>
                <input type="text" name="goal" value="<?= htmlspecialchars($client['goal']) ?>"><br><br>
            </div>

            <div class="form-block">
                <label>Notes:</label><br>
                <textarea name="notes" rows="4" cols="40"><?= htmlspecialchars($client['notes']) ?></textarea><br><br>
            </div>

            <button type="submit">Save changes</button>
        </form>
    </div>
</body>
</html>
