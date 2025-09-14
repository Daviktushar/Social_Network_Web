<?php
session_start();
require '../config.php';
if (!isset($_SESSION['user_id'])) { echo 'Not logged in'; exit; }
$id = intval($_POST['id']);
$action = $_POST['action'] === 'dislike' ? 'dislikes' : 'likes';

// simple increment
$stmt = $conn->prepare("UPDATE posts SET $action = $action + 1 WHERE id = ?");
$stmt->execute([$id]);
echo 'OK';
?>