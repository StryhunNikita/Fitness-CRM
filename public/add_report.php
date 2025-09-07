<?php
require_once __DIR__ . '/../inc/db.php';

$client_id = $_GET['id'];

$sql_client = "SELECT name FROM clients WHERE id = :id";
$stmt_client = $pdo->prepare($sql_client);
$stmt_client->execute([':id' => $client_id]);
$client = $stmt_client->fetch();

if (!$client) {
    die("Client not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST['action'];
    
    if ($action === "text") {
        $report = $_POST['report_text'];

        $sql = "INSERT INTO reports (client_id, report_text) VALUES (:client_id, :report_text)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':client_id' => $client_id,
            ':report_text' => $report
        ]);
    } elseif ($action === "file") {
        if (isset($_FILES['report_file']) && $_FILES['report_file']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'uploads/reports/';
            $ext = pathinfo($_FILES['report_file']['name'], PATHINFO_EXTENSION);
            $newFileName = $client_id . '_' . date('Y-m-d_H-i-s') . '.' . $ext;
            $fullPath = $uploadDir . $newFileName;

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            if (move_uploaded_file($_FILES['report_file']['tmp_name'], $fullPath)) {
                $sql = "INSERT INTO reports (client_id, file_path) VALUES (:client_id, :file_path)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':client_id' => $client_id,
                    ':file_path' => $fullPath
                ]);
            }
        }
    }

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="form-container">
        <header>
            <h1>Add Report for Client <?= htmlspecialchars($client['name']) ?></h1>
        </header>

        <form method="post" enctype="multipart/form-data">
            <div class="form-block">
                <h3>Add Text Report</h3>
                <textarea name="report_text" rows="6" placeholder="Enter report text..."></textarea><br>
                <button type="submit" name="action" value="text">Save Report</button>
            </div>

            <div class="form-block">
                <h3>Add File Report</h3>
                <input type="file" 
                       name="report_file" 
                       lang="en"
                       accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png"
                ><br>
                <button type="submit" name="action" value="file">Upload File</button>      
            </div>
        </form>

        <a href="view_reports.php?id=<?= htmlspecialchars($client_id) ?>" class="button link-button">📋 View All Reports</a>
    </div>
</body>
</html>