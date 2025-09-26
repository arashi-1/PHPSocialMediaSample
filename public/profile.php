<?php
session_start();
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/classes/User.php';
require_once __DIR__ . '/../app/classes/Post.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$db = new Database();
$conn = $db->getConnection();
$user = new User($conn);
$post = new Post($conn);

$currentUser = $user->findById($_SESSION['user_id']);
$message = "";

/* ---------------- PROFILE UPDATE ---------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $fullname   = trim($_POST['fullname']);
    $age        = intval($_POST['age']);
    $profilePic = $_FILES['profile_pic'];
    $picName    = $currentUser['profile_pic'];

    if ($profilePic['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        if (in_array($profilePic['type'], $allowedTypes) && $profilePic['size'] < 2*1024*1024) {
            $ext     = pathinfo($profilePic['name'], PATHINFO_EXTENSION);
            $picName = uniqid() . "." . $ext;
            $dest    = __DIR__ . "/assets/uploads/" . $picName;
            move_uploaded_file($profilePic['tmp_name'], $dest);
        } else {
            $message = "⚠️ Invalid profile picture.";
        }
    }

    if (empty($message)) {
        $updated = $user->update($_SESSION['user_id'], $fullname, $age, $picName);
        if ($updated) {
            $message      = "✅ Profile updated successfully.";
            $currentUser  = $user->findById($_SESSION['user_id']); // refresh
        } else {
            $message = "❌ Update failed.";
        }
    }
}

/* ---------------- ADD POST ---------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_post'])) {
    $description = trim($_POST['description']);
    $imgName = null;

    if (isset($_FILES['post_image']) && $_FILES['post_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['post_image']['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            if (in_array($_FILES['post_image']['type'], $allowedTypes) && $_FILES['post_image']['size'] < 2*1024*1024) {
                $ext     = pathinfo($_FILES['post_image']['name'], PATHINFO_EXTENSION);
                $imgName = uniqid() . "." . $ext;
                $dest    = __DIR__ . "/assets/uploads/" . $imgName;

                if (!is_dir(__DIR__ . "/assets/uploads/")) {
                    mkdir(__DIR__ . "/assets/uploads/", 0777, true);
                }

                if (!move_uploaded_file($_FILES['post_image']['tmp_name'], $dest)) {
                    $imgName = null;
                }
            }
        }
    }

    $post->create($_SESSION['user_id'], $imgName, $description);
    header("Location: profile.php");
    exit;
}

/* ---------------- DELETE POST ---------------- */
if (isset($_GET['delete_post'])) {
    $post->delete($_GET['delete_post'], $_SESSION['user_id']);
    header("Location: profile.php");
    exit;
}

$posts = $post->getUserPosts($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile</title>
    <link rel="stylesheet" href="assets/css/style.css"> <!-- external css -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">

        <!-- Left Column -->
        <div class="left-panel">
            <h1 class="logo">Social Network</h1>
            
            <!-- Profile Display -->
            <div class="profile-card">
                <img class="profile-pic" src="assets/uploads/<?= htmlspecialchars($currentUser['profile_pic']); ?>" alt="Profile Pic">
                <h2><?= htmlspecialchars($currentUser['fullname']); ?></h2>
                <p><?= htmlspecialchars($currentUser['email']); ?></p>
                <p>Age: <?= htmlspecialchars($currentUser['age']); ?></p>
                <button class="btn">Share Profile</button>
                <a href="logout.php" class="logout-btn">🚪 Logout</a>
            </div>

            <!-- Profile Edit Form -->
            <div class="profile-edit-card">
                <h3>Edit Profile</h3>
                <?php if ($message): ?>
                    <p class="<?= strpos($message, '✅') !== false ? 'success' : 'error' ?>"><?= $message ?></p>
                <?php endif; ?>
                <form method="post" enctype="multipart/form-data">
                    <div class="field">
                        <label>Full Name:</label>
                        <input type="text" name="fullname" value="<?= htmlspecialchars($currentUser['fullname']); ?>">
                    </div>
                    <div class="field">
                        <label>Age:</label>
                        <input type="number" name="age" value="<?= htmlspecialchars($currentUser['age']); ?>">
                    </div>
                    <div class="field">
                        <label>Profile Picture:</label>
                        <input type="file" name="profile_pic" accept="image/*">
                    </div>
                    <button type="submit" name="update_profile" class="btn">Save Changes</button>
                </form>
            </div>
        </div>

        <!-- Right Column -->
        <div class="right-panel">
            
            <!-- Create a Post -->
            <div class="post-card">
                <h3>Create a Post</h3>
                <form method="post" enctype="multipart/form-data" class="post-content">
                    <textarea name="description" placeholder="What's on your mind?" required></textarea><br>
                    <input type="file" name="post_image" accept="image/*"><br>
                    <div class="post-actions">
                        <button type="submit" name="add_post" class="btn">➕ Add Post</button>
                    </div>
                </form>
            </div>

            <!-- Posts -->
            <?php foreach ($posts as $p): ?>
            <div class="post-card">
                <div class="post-header">
                    <img src="assets/uploads/<?= htmlspecialchars($currentUser['profile_pic']); ?>" class="small-pic">
                    <div>
                        <p class="post-user"><?= htmlspecialchars($currentUser['fullname']); ?></p>
                        <p class="post-date"><?= $p['created_at']; ?></p>
                    </div>
                </div>

                <p class="post-desc"><?= htmlspecialchars($p['description']); ?></p>

                <div class="post-content">
                    <?php if ($p['image']): ?>
                        <img src="assets/uploads/<?= htmlspecialchars($p['image']); ?>" class="post-img">
                    <?php endif; ?>

                    <div class="post-actions">
                        <button class="likeBtn" data-id="<?= $p['id']; ?>">
                            👍 Like (<span id="likes-<?= $p['id']; ?>"><?= $p['likes']; ?></span>)
                        </button>
                        <button class="dislikeBtn" data-id="<?= $p['id']; ?>">
                            👎 Dislike (<span id="dislikes-<?= $p['id']; ?>"><?= $p['dislikes']; ?></span>)
                        </button>
                        <a href="profile.php?delete_post=<?= $p['id']; ?>" class="delete-btn">🗑 Delete</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

<script>
$(".likeBtn, .dislikeBtn").on("click", function() {
    let postId = $(this).data("id");
    let action = $(this).hasClass("likeBtn") ? "like" : "dislike";

    $.post("ajax/like_post.php", { post_id: postId, action: action }, function(res) {
        if (res.status === "success") {
            $("#likes-" + postId).text(res.likes);
            $("#dislikes-" + postId).text(res.dislikes);
        }
    }, "json");
});
</script>
</body>
</html>
