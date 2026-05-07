<?php
require_once '../includes/config.php';
header('Content-Type: application/json');
if (!isLoggedIn()) { echo json_encode(['error'=>'not logged in']); exit; }
$id = (int)($_GET['id'] ?? 0);
$conn = getDBConnection();
$order = $conn->query("SELECT status, estimated_time FROM orders WHERE id=$id AND user_id={$_SESSION['user_id']}")->fetch_assoc();
$conn->close();
echo json_encode($order ?: ['error'=>'not found']);
