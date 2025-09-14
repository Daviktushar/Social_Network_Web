<?php
session_start();
require 'config.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $age = intval($_POST['age']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email.";
    if (strlen($password) < 4) $errors[] = "Password should be at least 4 characters.";
    if ($password !== $confirm) $errors[] = "Passwords do not match.";
    if ($age <= 0) $errors[] = "Enter a valid age.";

    // check unique email
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    if ($stmt->fetch()) $errors[] = "Email already registered.";

    // handle profile picture
    $profile_pic = 'default.png';
    if (empty($errors) && !empty($_FILES['profile_pic']['name'])) {
        $allowed = ['jpg','jpeg','png','gif'];
        $ext = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $errors[] = "Invalid image type.";
        } elseif ($_FILES['profile_pic']['size'] > 2*1024*1024) {
            $errors[] = "Image size must be under 2MB.";
        } else {
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/','', $_FILES['profile_pic']['name']);
            $target = 'upload/' . $filename;
            if (!move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target)) {
                $errors[] = "Failed to upload image.";
            } else {
                $profile_pic = $filename;
            }
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, age, profile_pic) VALUES (?,?,?,?,?)");
        $stmt->execute([$name, $email, $hash, $age, $profile_pic]);
        header('Location: index.php?registered=1');
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Signup - Social Network</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h2>Sign Up</h2>
    <?php if(!empty($errors)): ?>
        <div class="error"><?=implode('<br>', array_map('htmlspecialchars',$errors))?></div>
    <?php endif; ?>
    <form method="post" action="signup.php" enctype="multipart/form-data">
        <label>Full Name</label>
        <input type="text" name="name" required>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required>
        <label>Age</label>
        <input type="number" name="age" required>
        <label>Profile Picture (optional)</label>
        <input type="file" name="profile_pic" accept="image/*">
        <button type="submit">Sign Up</button>
    </form>
    <p>Already have an account? <a href="index.php">Login</a></p>
</div>
</body>
</html>
