<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$uid = $_SESSION['user_id'];
// fetch user
$stmt = $conn->prepare("SELECT id, full_name, email, age, profile_pic FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$uid]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    echo "User not found"; exit;
}

// fetch posts
$stmt = $conn->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$uid]);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Profile - Social Network</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="assets/script.js"></script>
<style>
/* General container */
body {
  font-family: Arial, sans-serif;
  background: #f0f2f5;
  margin: 0;
  padding: 0;
}

.container {
  max-width: 800px;
  margin: 20px auto;
  padding: 15px;
}

/* Top bar */
.topbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: #1877f2;
  color: #fff;
  padding: 12px 18px;
  border-radius: 8px;
}

.topbar h2 {
  margin: 0;
}

.topbar .btn {
  background: #fff;
  color: #1877f2;
  padding: 6px 12px;
  text-decoration: none;
  border-radius: 5px;
  font-weight: bold;
  transition: 0.3s;
}

.topbar .btn:hover {
  background: #e4e6eb;
}

/* Profile section */
.profile {
  display: flex;
  align-items: center;
  background: #fff;
  padding: 15px;
  margin-top: 15px;
  border-radius: 10px;
  box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

.avatar {
  width: 90px;
  height: 90px;
  border-radius: 50%;
  object-fit: cover;
  margin-right: 15px;
  border: 3px solid #1877f2;
}

.details h3 {
  margin: 0;
}

#editProfile {
  background: #fff;
  padding: 15px;
  margin: 15px 0;
  border-radius: 10px;
  box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

/* Post form */
#postForm {
  background: #fff;
  padding: 15px;
  border-radius: 10px;
  margin: 15px 0;
  box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

#postForm textarea {
  width: 100%;
  min-height: 80px;
  padding: 8px;
  border: 1px solid #ddd;
  border-radius: 8px;
  resize: none;
  margin-bottom: 8px;
}

#postForm button {
  background: #1877f2;
  color: #fff;
  border: none;
  padding: 8px 14px;
  border-radius: 6px;
  cursor: pointer;
  font-weight: bold;
  transition: 0.3s;
}

#postForm button:hover {
  background: #145dbf;
}

/* Posts */
.post {
  background: #fff;
  padding: 12px;
  border-radius: 10px;
  margin: 15px 0;
  box-shadow: 0 3px 8px rgba(0,0,0,0.1);
  transition: transform 0.2s;
}

.post:hover {
  transform: scale(1.01);
}

/* Make post images full width */
.postimg {
  width: 100%;
  max-height: 400px;
  object-fit: cover;
  border-radius: 8px;
  margin-top: 8px;
  display: block;
}

/* Post actions */
.post-actions {
  margin-top: 10px;
}

.post-actions button {
  background: #d8dadf;
  border: none;
  margin-right: 8px;
  padding: 6px 12px;
  border-radius: 6px;
  cursor: pointer;
  font-weight: bold;
  transition: 0.3s;
}

.post-actions button:hover {
  background: #b0b3b8;
}

.likeBtn {
  color: #1877f2;
}

.dislikeBtn {
  color: #e0245e;
}

.deleteBtn {
  color: #333;
}
</style>
</head>
<body>
<div class="container">
    <div class="topbar">
        <h2>Your Profile</h2>
        <a href="logout.php" class="btn">Logout</a>
    </div>
    <div class="profile">
        <img src="upload/<?=htmlspecialchars($user['profile_pic'])?>" class="avatar">
        <div class="details">
            <h3 id="name"><?=htmlspecialchars($user['full_name'])?></h3>
            <p>Email: <?=htmlspecialchars($user['email'])?></p>
            <p>Age: <span id="age"><?=htmlspecialchars($user['age'])?></span></p>
            <button id="editProfileBtn">Edit Profile</button>
        </div>
    </div>

    <div id="editProfile" style="display:none;">
        <h3>Edit Profile</h3>
        <form id="profileForm" enctype="multipart/form-data">
            <label>Full name</label><input type="text" name="full_name" value="<?=htmlspecialchars($user['full_name'])?>" required>
            <label>Age</label><input type="number" name="age" value="<?=htmlspecialchars($user['age'])?>" required>
            <label>Change profile picture</label><input type="file" name="profile_pic" accept="image/*">
            <input type="hidden" name="action" value="update_profile">
            <button type="submit">Save</button>
            <button type="button" id="cancelEdit">Cancel</button>
        </form>
        <div id="editMsg"></div>
    </div>

    <hr>
    <h3>Create Post</h3>
    <form id="postForm" enctype="multipart/form-data">
        <textarea name="description" placeholder="What's on your mind?" required></textarea>
        <input type="file" name="image" accept="image/*">
        <button type="submit">Post</button>
    </form>
    <div id="postMsg"></div>
    <hr>
    <h3>Your Posts</h3>
    <div id="posts">
        <?php foreach($posts as $p): ?>
            <div class="post" data-id="<?= $p['id'] ?>">
                <p><?= nl2br(htmlspecialchars($p['description'])) ?></p>
                <?php if($p['image']): ?>
                    <img src="upload/<?= htmlspecialchars($p['image']) ?>" class="postimg">
                <?php endif; ?>
                <div class="post-actions">
                    <button class="likeBtn">👍 <span class="count"><?= $p['likes'] ?></span></button>
                    <button class="dislikeBtn">👎 <span class="count"><?= $p['dislikes'] ?></span></button>
                    <button class="deleteBtn">Delete</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
