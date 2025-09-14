<?php
session_start();
require '../config.php';
if (!isset($_SESSION['user_id'])) { echo 'Not logged in'; exit; }

$full = trim($_POST['full_name']);
$age = intval($_POST['age']);
$uid = $_SESSION['user_id'];

$profile_pic = null;
if (!empty($_FILES['profile_pic']['name'])) {
    $allowed = ['jpg','jpeg','png','gif'];
    $ext = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) { echo 'Invalid image type'; exit; }
    $filename = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/','', $_FILES['profile_pic']['name']);
    if (!move_uploaded_file($_FILES['profile_pic']['tmp_name'], '../upload/'.$filename)) {
        echo 'Upload failed'; exit;
    }
    $profile_pic = $filename;
}

// update
if ($profile_pic) {
    $stmt = $conn->prepare("UPDATE users SET full_name = ?, age = ?, profile_pic = ? WHERE id = ?");
    $stmt->execute([$full, $age, $profile_pic, $uid]);
} else {
    $stmt = $conn->prepare("UPDATE users SET full_name = ?, age = ? WHERE id = ?");
    $stmt->execute([$full, $age, $uid]);
}
echo 'Profile updated';
?>