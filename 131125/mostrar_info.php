<?php

require __DIR__.'/PRT27.php';
$stmt = $pdo->query("SELECT NOW() AS ahora, DATABASE() AS db");
$row = $stmt->fetch();
echo "<h2>CONEXIÓN EXITOSA</h2>";
echo "<p>BD actual: <b>{$row['db']}</b></p>";
echo "<p>MySQL dice: <b>{$row['ahora']}</b></p>";

try {
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt -> fetchAll(PDO::FETCH_NUM);
}   catch (Throwable $e) {
    die ("Error al listar las tablas: ". htmlspecialchars($e->getMessage()));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tablas en la base de datos</h1>

    <?php if (!$tables): ?>
        <p>No hay tablas en la base de datos.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($tables as $films): ?>
                <li><?= htmlspecialchars($films[0]) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
