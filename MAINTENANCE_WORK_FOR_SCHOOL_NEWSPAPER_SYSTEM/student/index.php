<?php require_once 'classloader.php'; ?>

<?php
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal - School Newspaper</title>
    <link rel="stylesheet" href="../modern-newspaper-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="d-flex justify-between align-center">
                <div>
                    <h1><i class="fas fa-user-graduate"></i> Student Portal</h1>
                    <p>Welcome back, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
                </div>
                <div class="d-flex align-center gap-3">
                    <a href="logout.php" class="btn btn-outline">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Navigation -->
        <nav class="nav">
            <div class="nav-links">
                <a href="index.php" class="active">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="articles_submitted.php">
                    <i class="fas fa-file-alt"></i> My Articles
                </a>
                <a href="shared_articles.php">
                    <i class="fas fa-newspaper"></i> Published Articles
                </a>
                <a href="register.php">
                    <i class="fas fa-user-plus"></i> Profile
                </a>
            </div>
        </nav>

        <!-- Quick Stats -->
        <div class="dashboard-grid">
            <div class="stats-card">
                <div class="stats-number">
                    <?php
                    // This would need to be implemented in the class
                    echo "0";
                    ?>
                </div>
                <div class="stats-label">My Articles</div>
            </div>

            <div class="stats-card">
                <div class="stats-number">
                    <?php
                    $articles = $articleObj->getActiveArticles();
                    echo count($articles);
                    ?>
                </div>
                <div class="stats-label">Published Articles</div>
            </div>

            <div class="stats-card">
                <div class="stats-number">
                    <?php
                    $categories = $categoryObj->getCategories();
                    echo count($categories);
                    ?>
                </div>
                <div class="stats-label">Categories</div>
            </div>
        </div>

        <!-- Submit Article Form -->
        <div class="card fade-in">
            <div class="card-header">
                <h2><i class="fas fa-pen-fancy"></i> Submit New Article</h2>
                <p>Share your story with the school community</p>
            </div>

            <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                <div class="d-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-heading"></i> Article Title
                        </label>
                        <input type="text" class="form-input" name="title" placeholder="Enter a compelling title" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-tags"></i> Category
                        </label>
                        <select name="category_id" class="form-select">
                            <option value="">-- Select Category --</option>
                            <?php
                            $categories = $categoryObj->getCategories();
                            foreach ($categories as $cat) {
                            ?>
                                <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-align-left"></i> Article Content
                    </label>
                    <textarea name="description" class="form-textarea" placeholder="Write your article here... Share your thoughts, news, or creative content with the school community." rows="8" required></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-image"></i> Featured Image (Optional)
                    </label>
                    <input type="file" class="form-input" id="article_image" name="article_image" accept="image/*">
                    <small class="text-muted">Supported formats: JPG, PNG, GIF (Max: 5MB)</small>
                </div>

                <div class="d-flex justify-center mt-4">
                    <button type="submit" class="btn btn-primary" name="insertArticleBtn">
                        <i class="fas fa-paper-plane"></i> Submit Article
                    </button>
                </div>
            </form>
        </div>

        <!-- Recent Articles -->
        <div class="card fade-in">
            <div class="card-header">
                <h2><i class="fas fa-newspaper"></i> Latest Published Articles</h2>
                <p>Recent articles from the school newspaper</p>
            </div>

            <div class="card-body">
                <?php $articles = $articleObj->getActiveArticles(); ?>
                <?php if (empty($articles)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-newspaper text-muted" style="font-size: 3rem;"></i>
                        <h4 class="text-muted">No articles published yet</h4>
                        <p class="text-muted">Be the first to submit an article and get it published!</p>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($articles as $article): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="article-card">
                                    <div class="article-header">
                                        <h4 class="article-title"><?php echo htmlspecialchars($article['title']); ?></h4>
                                        <div class="article-meta">
                                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($article['username']); ?> |
                                            <i class="fas fa-calendar"></i> <?php echo date('M j, Y', strtotime($article['created_at'])); ?>
                                        </div>
                                        <?php if ($article['is_admin'] == 1): ?>
                                            <span class="badge badge-warning">
                                                <i class="fas fa-crown"></i> Admin Post
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="article-body">
                                        <?php if (!empty($article['image_path'])): ?>
                                            <img src="../<?php echo htmlspecialchars($article['image_path']); ?>"
                                                 alt="Article Image" class="article-image">
                                        <?php endif; ?>

                                        <?php if (!empty($article['category_name'])): ?>
                                            <span class="badge badge-info mb-3">
                                                <i class="fas fa-tag"></i> <?php echo htmlspecialchars($article['category_name']); ?>
                                            </span>
                                        <?php endif; ?>

                                        <div class="article-excerpt">
                                            <?php echo htmlspecialchars(substr($article['content'], 0, 150)); ?>
                                            <?php if (strlen($article['content']) > 150): ?>
                                                ...
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tips for Students -->
        <div class="card fade-in">
            <div class="card-header">
                <h2><i class="fas fa-lightbulb"></i> Writing Tips</h2>
                <p>Improve your articles with these helpful tips</p>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-4">
                        <i class="fas fa-heading text-primary" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                        <h4>Compelling Headlines</h4>
                        <p>Create attention-grabbing titles that make readers want to click and read your article.</p>
                    </div>
                    <div class="col-md-4 text-center mb-4">
                        <i class="fas fa-edit text-secondary" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                        <h4>Clear Writing</h4>
                        <p>Use simple, clear language. Get to the point quickly and organize your thoughts logically.</p>
                    </div>
                    <div class="col-md-4 text-center mb-4">
                        <i class="fas fa-camera text-success" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                        <h4>Visual Appeal</h4>
                        <p>Add relevant images to make your articles more engaging and visually appealing.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="text-center mt-5 py-4" style="background: var(--background); border-top: 1px solid var(--border);">
        <div class="container">
            <p class="text-muted">
                <i class="fas fa-graduation-cap"></i> Student Portal - School Newspaper |
                <i class="fas fa-code"></i> Built with modern web technologies
            </p>
        </div>
    </div>
</body>
</html>
