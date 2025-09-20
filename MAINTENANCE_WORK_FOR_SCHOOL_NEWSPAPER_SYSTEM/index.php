<?php require_once 'student/classloader.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Newspaper - Digital Edition</title>
    <link rel="stylesheet" href="modern-newspaper-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="text-center">
                <h1><i class="fas fa-newspaper"></i> School Newspaper</h1>
                <p>Digital Edition - Stay informed with the latest news and stories</p>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Navigation -->
        <nav class="nav">
            <div class="nav-links">
                <a href="index.php" class="active">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="student/login.php">
                    <i class="fas fa-pen"></i> Student Portal
                </a>
                <a href="admin/login.php">
                    <i class="fas fa-user-shield"></i> Admin Panel
                </a>
            </div>
        </nav>

        <!-- Welcome Section -->
        <div class="text-center mb-5 fade-in">
            <h2 class="mb-3">Welcome to Our Digital Newspaper</h2>
            <p class="text-lg">Discover the latest stories, news, and creative content from our school community</p>
        </div>

        <!-- Login Options -->
        <div class="dashboard-grid">
            <div class="card fade-in">
                <div class="card-header">
                    <h3><i class="fas fa-user-graduate"></i> Student Portal</h3>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <i class="fas fa-pen-fancy text-primary" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    </div>
                    <p>Share your stories, submit articles, and contribute to our school newspaper. Join our community of young writers and journalists.</p>
                    <div class="text-center mt-4">
                        <a href="student/login.php" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt"></i> Login as Student
                        </a>
                    </div>
                </div>
            </div>

            <div class="card fade-in">
                <div class="card-header">
                    <h3><i class="fas fa-user-tie"></i> Admin Panel</h3>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <i class="fas fa-crown text-secondary" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    </div>
                    <p>Manage content, review submissions, and oversee the publication process. Maintain the quality and integrity of our school newspaper.</p>
                    <div class="text-center mt-4">
                        <a href="admin/login.php" class="btn btn-secondary">
                            <i class="fas fa-sign-in-alt"></i> Login as Admin
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Published Articles Section -->
        <div class="card fade-in">
            <div class="card-header">
                <h2><i class="fas fa-newspaper"></i> Latest Articles</h2>
                <p>Recent publications from our student journalists</p>
            </div>

            <div class="card-body">
                <?php $articles = $articleObj->getActiveArticles(); ?>
                <?php if (empty($articles)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-newspaper text-muted" style="font-size: 3rem;"></i>
                        <h4 class="text-muted">No articles published yet</h4>
                        <p class="text-muted">Check back soon for the latest stories and news from our school community.</p>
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
                                                <i class="fas fa-crown"></i> Admin Message
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="article-body">
                                        <?php if (!empty($article['image_path'])): ?>
                                            <img src="<?php echo htmlspecialchars($article['image_path']); ?>"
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

        <!-- Features Section -->
        <div class="card fade-in">
            <div class="card-header">
                <h2><i class="fas fa-star"></i> Why Choose Our Digital Newspaper?</h2>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-4">
                        <i class="fas fa-users text-primary" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                        <h4>Community Driven</h4>
                        <p>Content created by students, for students. Every article reflects our school community's voice and experiences.</p>
                    </div>
                    <div class="col-md-4 text-center mb-4">
                        <i class="fas fa-clock text-secondary" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                        <h4>Real-time Updates</h4>
                        <p>Get the latest news and stories as they happen. Our digital platform ensures you never miss important updates.</p>
                    </div>
                    <div class="col-md-4 text-center mb-4">
                        <i class="fas fa-mobile-alt text-success" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                        <h4>Mobile Friendly</h4>
                        <p>Access our newspaper anywhere, anytime. Optimized for all devices so you can read on the go.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="text-center mt-5 py-4" style="background: var(--background); border-top: 1px solid var(--border);">
        <div class="container">
            <p class="text-muted">
                <i class="fas fa-heart text-danger"></i>
                Powered by School Newspaper System |
                <i class="fas fa-code"></i> Built with modern web technologies
            </p>
        </div>
    </div>
</body>
</html>
