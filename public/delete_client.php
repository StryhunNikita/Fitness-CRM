<?php
require_once __DIR__ . '/../inc/db.php';

if (!isset($_GET['id'])) {
    die("Клиент найден.");
}

$client_id = $_GET['id'];

$sql = "DELETE FROM clients WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $client_id]);

header("Location: index.php");
exit;
?>