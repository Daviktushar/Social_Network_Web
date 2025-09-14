<?php
session_start();
require '../config.php';
if (!isset($_SESSION['user_id'])) { echo 'Not logged in'; exit; }
$id = intval($_POST['id']);
$stmt = $conn->prepare("SELECT image FROM posts WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ($row) {
    if ($row['image']) {
        @unlink('../upload/'.$row['image']);
    }
    $stmt = $conn->prepare("DELETE FROM posts WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);
    echo 'Deleted';
} else {
    echo 'Post not found or permission denied';
}
?>