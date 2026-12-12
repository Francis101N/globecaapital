<?php
session_start();
require_once('connect.php');
require_once('fns.php');

if (!isset($_SESSION['admin_user']) || empty($_SESSION['admin_user'])) {
    header("Location: index");
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}

if (!$id || $id <= 0) {
    header("Location: miner_orders?error=" . urlencode("Invalid mining equipment order ID."));
    exit;
}

$checkStmt = $conn->prepare("SELECT id, reference FROM miner_orders WHERE id = ? LIMIT 1");
if (!$checkStmt) {
    header("Location: miner_orders?error=" . urlencode("Unable to verify order before deletion."));
    exit;
}

$checkStmt->bind_param("i", $id);
$checkStmt->execute();
$checkRes = $checkStmt->get_result();
$existingOrder = $checkRes ? $checkRes->fetch_assoc() : null;
$checkStmt->close();

if (!$existingOrder) {
    header("Location: miner_orders?error=" . urlencode("Mining equipment order not found."));
    exit;
}

$delStmt = $conn->prepare("DELETE FROM miner_orders WHERE id = ? LIMIT 1");
if (!$delStmt) {
    header("Location: miner_orders?error=" . urlencode("Failed to prepare order deletion."));
    exit;
}

$delStmt->bind_param("i", $id);

if ($delStmt->execute()) {
    $delStmt->close();
    $refParam = !empty($existingOrder['reference']) ? '&deleted_ref=' . urlencode((string)$existingOrder['reference']) : '';
    header("Location: miner_orders?deleted=1" . $refParam);
    exit;
} else {
    $errMsg = $delStmt->error;
    $delStmt->close();
    header("Location: miner_orders?error=" . urlencode("Could not delete order: " . $errMsg));
    exit;
}
