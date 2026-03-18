<?php
session_start();
require 'db1.php';


$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    $_SESSION['msg'] = "Invalid asset ID!";
    header("Location: index.php");
    exit();
}

try {

    $verify = $pdo->prepare("SELECT id FROM assets WHERE id = ?");
    $verify->execute([$id]);
    $asset = $verify->fetch(PDO::FETCH_ASSOC);
    
    if (!$asset) {
        $_SESSION['msg'] = "Asset not found!";
    } else {
        $stmt = $pdo->prepare("DELETE FROM assets WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['msg'] = "✓ Asset deleted successfully!";
    }
} catch (PDOException $e) {
    $_SESSION['msg'] = "⚠️ Error deleting asset: " . $e->getMessage();
}

header("Location: index.php");
exit();
?>