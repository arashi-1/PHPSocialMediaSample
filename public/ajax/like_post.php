<?php
session_start();
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../app/classes/Post.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'msg' => 'Not logged in']);
    exit;
}

if (isset($_POST['post_id']) && isset($_POST['action'])) {
    $db = new Database();
    $conn = $db->getConnection();
    $post = new Post($conn);

    $userId = $_SESSION['user_id'];
    $postId = $_POST['post_id'];
    $action = $_POST['action']; // like or dislike

    // Check if reaction already exists
    $stmt = $conn->prepare("SELECT * FROM post_reactions WHERE user_id = :user_id AND post_id = :post_id");
    $stmt->execute([':user_id' => $userId, ':post_id' => $postId]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        if ($existing['reaction'] === $action) {
            // Same reaction → remove (toggle off)
            $stmt = $conn->prepare("DELETE FROM post_reactions WHERE id = :id");
            $stmt->execute([':id' => $existing['id']]);
            $status = 'removed';
        } else {
            // Different reaction → update
            $stmt = $conn->prepare("UPDATE post_reactions SET reaction = :reaction WHERE id = :id");
            $stmt->execute([':reaction' => $action, ':id' => $existing['id']]);
            $status = 'updated';
        }
    } else {
        // New reaction
        $stmt = $conn->prepare("INSERT INTO post_reactions (user_id, post_id, reaction) VALUES (:user_id, :post_id, :reaction)");
        $stmt->execute([':user_id' => $userId, ':post_id' => $postId, ':reaction' => $action]);
        $status = 'added';
    }

    // Get updated counts
    $reactions = $post->getReactions($postId);

    echo json_encode([
        'status' => 'success',
        'action_status' => $status,
        'likes' => $reactions['likes'] ?? 0,
        'dislikes' => $reactions['dislikes'] ?? 0
    ]);
}
?>
