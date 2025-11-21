<?php
require 'db.php';

$id = $_GET['id'] ?? null;

if ($id && ctype_digit($id)) {
    $stmt = $conn->prepare("DELETE FROM notes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: index.php");
exit;
?>
