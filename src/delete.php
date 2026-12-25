<?php

declare(strict_types=1);

require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('DELETE FROM formations WHERE id = :id');
$stmt->execute([':id' => $id]);

header('Location: index.php?deleted=1');
exit;