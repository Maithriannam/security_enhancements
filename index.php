<?php
session_start();
require_once 'includes/db.php';

$search_query = isset($_GET['query']) ? trim($_GET['query']) : '';

if (!empty($search_query)) {
    $sql = "SELECT id, title, content FROM posts WHERE title LIKE ? OR content LIKE ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $search_param = "%" . $search_query . "%";
    $stmt->bind_param("ss", $search_param, $search_param);
    $stmt->execute();
    $result = $stmt->get_result();
    $title_text = "Search Results for '{$search_query}'";
} else {
    $sql = "SELECT id, title, content FROM posts ORDER BY id DESC";
    $result = $conn->query($sql);
    $title_text = "Recent Articles";
}

$posts = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $posts[] = $row;
    }
}

if (isset($stmt)) {
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Awesome Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .hero-section {
            background: url('https://picsum.photos/1200/500') no-repeat center center;
            background-size: cover;
            color: white;
            text-shadow: 2px 2px 4px #000000;
            padding: 10rem 0;
            position: relative;
        }
        .hero-section::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }
        .hero-content {
            position: relative;
            z-index: 2;
        }
        .post-card {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }
        .post-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important;
        }
        footer {
            background-color: #343a40;
            color: #f8f9fa;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">My Cute Blog 💖</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="manage_posts.php">Manage Posts</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero-section text-center d-flex align-items-center justify-content-center">
        <div class="hero-content">
            <h1 class="display-3 fw-bold">Welcome to My Cute Blog!</h1>
            <p class="lead">Find interesting stories, tech tips, and more.</p>
            <form class="d-flex justify-content-center mt-4" action="index.php" method="GET">
                <div class="input-group" style="max-width: 600px;">
                    <input type="search" class="form-control form-control-lg" placeholder="Search for a post..." aria-label="Search" name="query" value="<?php echo htmlspecialchars($search_query); ?>">
                    <button class="btn btn-primary btn-lg" type="submit">Search</button>
                </div>
            </form>
        </div>
    </div>

    <div class="container my-5">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4 text-center"><?php echo htmlspecialchars($title_text); ?></h2>
            </div>
            <?php if (!empty($posts)): ?>
                <?php foreach ($posts as $post): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card post-card h-100 shadow-sm">
                            <div class="card-body">
                                <h3 class="card-title text-primary"><?php echo htmlspecialchars($post['title']); ?></h3>
                                <p class="card-text text-muted"><?php echo nl2br(substr(htmlspecialchars($post['content']), 0, 150)) . '...'; ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <?php echo !empty($search_query) ? "No posts found for your search." : "No posts found. Start adding some!"; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="py-4 mt-auto">
        <div class="container text-center">
            <p class="m-0">&copy; 2025 My Cute Blog. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>