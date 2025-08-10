<?php
session_start();

// Admin కాని యూజర్లు ఈ పేజీని యాక్సెస్ చేయకుండా నిరోధిస్తుంది
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

require_once 'includes/db.php';

// Add Post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_post'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $sql = "INSERT INTO posts (title, content) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $title, $content);
    $stmt->execute();
    $stmt->close();
    header('Location: manage_posts.php');
    exit;
}

// Edit Post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_post'])) {
    $postId = $_POST['id'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $sql = "UPDATE posts SET title = ?, content = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $title, $content, $postId);
    $stmt->execute();
    $stmt->close();
    header('Location: manage_posts.php');
    exit;
}

// Delete Post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_post'])) {
    $postId = $_POST['id'];
    $sql = "DELETE FROM posts WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    $stmt->close();
    header('Location: manage_posts.php');
    exit;
}

$sql = "SELECT id, title, content FROM posts ORDER BY id DESC";
$result = $conn->query($sql);
$posts = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $posts[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Manage Posts</h1>
            <a href="index.php" class="btn btn-secondary">Back to Homepage</a>
        </div>

        <h3>Add New Post</h3>
        <form method="POST" action="manage_posts.php" class="mb-5">
            <input type="hidden" name="add_post">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
                <label for="content" class="form-label">Content</label>
                <textarea class="form-control" id="content" name="content" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Add Post</button>
        </form>

        <h3>Existing Posts</h3>
        <?php if (!empty($posts)): ?>
            <?php foreach ($posts as $post): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <form method="POST" action="manage_posts.php">
                            <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                            <div class="mb-3">
                                <label for="edit-title-<?php echo $post['id']; ?>" class="form-label">Title</label>
                                <input type="text" class="form-control" id="edit-title-<?php echo $post['id']; ?>" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit-content-<?php echo $post['id']; ?>" class="form-label">Content</label>
                                <textarea class="form-control" id="edit-content-<?php echo $post['id']; ?>" name="content" rows="3" required><?php echo htmlspecialchars($post['content']); ?></textarea>
                            </div>
                            <button type="submit" name="edit_post" class="btn btn-warning me-2">Edit Post</button>
                            <button type="submit" name="delete_post" class="btn btn-danger">Delete Post</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info">No posts to display.</div>
        <?php endif; ?>
    </div>
</body>
</html>