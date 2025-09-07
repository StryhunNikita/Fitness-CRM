<?php
require_once __DIR__ . '/../inc/db.php';

$report_id = $_GET['id'] ?? null;
if (!$report_id) {
    die("ID отчёта не указан.");
}

$sql = "DELETE FROM reports WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $report_id]);

header("Location: index.php");
exit;
?>