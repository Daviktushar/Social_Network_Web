<?php
session_start();
require '../config.php';
if (!isset($_SESSION['user_id'])) { echo 'Not logged in'; exit; }

$desc = trim($_POST['description']);
$image = null;

if (!empty($_FILES['image']['name'])) {
    $allowed = ['jpg','jpeg','png','gif'];
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) { echo 'Invalid image type'; exit; }
    $filename = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/','', $_FILES['image']['name']);
    if (!move_uploaded_file($_FILES['image']['tmp_name'], '../upload/'.$filename)) {
        echo 'Upload failed'; exit;
    }
    $image = $filename;
}

$stmt = $conn->prepare("INSERT INTO posts (user_id, description, image) VALUES (?,?,?)");
$stmt->execute([$_SESSION['user_id'], $desc, $image]);
echo 'Post added';
?>