<?php
require_once __DIR__ . '/../inc/db.php';

$client_id = $_GET['id'] ?? null;

if (!$client_id) {
    die("Client ID not specified.");
}

// Получаем имя клиента
$sql = "SELECT name FROM clients WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $client_id]);
$client = $stmt->fetch();

if (!$client) {
    die("Client not found.");
}

// Получаем отчёты этого клиента
$sql_reports = "SELECT * FROM reports WHERE client_id = :id ORDER BY created_at DESC";
$stmt_reports = $pdo->prepare($sql_reports);
$stmt_reports->execute([':id' => $client_id]);
$reports = $stmt_reports->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client reports</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Client reports<?= htmlspecialchars($client['name']) ?></h1>
    </header>

    <div class="form-container">
        <a href="index.php" class="link-button">← Back to clients</a>

        <?php if (empty($reports)): ?>
            <p>There are no reports yet.</p>
        <?php else: ?>
            <?php foreach ($reports as $report): ?>
                <div class="report-card">
                    <div class="report-header">
                        <h3>📝 Report from <?= htmlspecialchars($report['created_at']) ?></h3>
                        <a href="delete_report.php?id=<?= $report['id'] ?>" class="btn-danger" onclick="return confirm('Удалить этот отчёт?')">🗑 Delete</a>
                    </div>

                    <?php if (!empty($report['report_text'])): ?>
                        <p><?= nl2br(htmlspecialchars($report['report_text'])) ?></p>
                    <?php endif; ?>

                    <?php if (!empty($report['file_path'])): ?>
                        <p>
                            <a href="<?= htmlspecialchars($report['file_path']) ?>" target="_blank" class="link-button small">📎 Download file</a>
                        </p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>