<?php
require_once '../includes/db.php';

$id = $_GET['id'] ?? null;
$item = null;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Item ophalen</title>
</head>
<body>

<?php if (!$id): ?>
    <p>Geen ID opgegeven.</p>
<?php elseif (!$item): ?>
    <p>Item niet gevonden.</p>
<?php else: ?>
    <h1><?= htmlspecialchars($item['titel']) ?></h1>
    <p><?= htmlspecialchars($item['omschrijving']) ?></p>
<?php endif; ?>

</body>
</html>