<?php
require_once __DIR__ . '/../inc/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $goal = $_POST['goal'];
    $notes = $_POST['notes'];

    $sql = "INSERT INTO clients (name, contact, goal, notes)
            VALUES (:name, :contact, :goal, :notes)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':contact' => $contact,
        ':goal' => $goal,
        ':notes' => $notes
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
    <title>Add client</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Add client</h1>
    </header>

    <div class="form-container">
        <form action="#" method="post">
            <div class="form=block">
                <label>Client name:</label><br>
                <input type="text" name="name"><br><br>
            </div>

            <div class="form-block">
                <label>Contact:</label><br>
                <input type="text" name="contact"><br><br>
            </div>

            <div class="form-block">
                <label>Client's goal:</label><br>
                <input type="text" name="goal"><br><br>
            </div>

            <div class="form-block">
                <label>Notes:</label><br>
                <textarea name="notes" rows="4" cols="40"></textarea><br><br>
            </div>

            <button type="submit">Save</button>
        </form>
    </div>
</body>
</html>