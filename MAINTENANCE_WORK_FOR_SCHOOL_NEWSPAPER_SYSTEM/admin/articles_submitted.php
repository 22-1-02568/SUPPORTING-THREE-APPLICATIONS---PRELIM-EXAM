<?php require_once 'classloader.php'; ?>

<?php
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../student/index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Published Articles - Admin Panel</title>
    <link rel="stylesheet" href="../modern-newspaper-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
        .article-image {
            max-width: 100%;
            max-height: 300px;
            margin-bottom: 15px;
            border-radius: 8px;
        }
        .notifications-container {
            max-height: 300px;
            overflow-y: auto;
        }
        .notification-item {
            padding: 15px;
            border-bottom: 1px solid var(--border);
            transition: background-color 0.3s ease;
        }
        .notification-item.unread {
            background-color: rgba(var(--primary-rgb), 0.1);
        }
        .notification-item:hover {
            background-color: rgba(var(--primary-rgb), 0.05);
        }
        .edit-form {
            background: rgba(var(--primary-rgb), 0.02);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 1rem;
        }
        .article-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .article-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="d-flex justify-between align-center">
                <div>
                    <h1><i class="fas fa-newspaper"></i> Published Articles</h1>
                    <p>Manage and edit your published articles</p>
                </div>
                <div class="d-flex align-center gap-3">
                    <button class="btn btn-outline" data-toggle="modal" data-target="#notificationsModal">
                        <i class="fas fa-bell"></i> Notifications
                        <span class="notification-badge" style="display: none;"></span>
                    </button>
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
                <a href="index.php">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="articles_from_students.php">
                    <i class="fas fa-file-alt"></i> Student Articles
                </a>
                <a href="articles_submitted.php" class="active">
                    <i class="fas fa-newspaper"></i> Published Articles
                </a>
                <a href="categories.php">
                    <i class="fas fa-tags"></i> Categories
                </a>
                <a href="register.php">
                    <i class="fas fa-user-plus"></i> Add User
                </a>
            </div>
        </nav>

        <!-- Quick Stats -->
        <div class="dashboard-grid">
            <div class="stats-card">
                <div class="stats-number">
                    <?php
                    $articles = $articleObj->getArticlesByUserID($_SESSION['user_id']);
                    echo count($articles);
                    ?>
                </div>
                <div class="stats-label">My Articles</div>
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

            <div class="stats-card">
                <div class="stats-number">
                    <?php
                    $allArticles = $articleObj->getActiveArticles();
                    echo count($allArticles);
                    ?>
                </div>
                <div class="stats-label">Total Published</div>
            </div>
        </div>

        <!-- Submit Article Form -->
        <div class="card fade-in">
            <div class="card-header">
                <h2><i class="fas fa-plus-circle"></i> Submit New Article</h2>
                <p>Create and publish a new article</p>
            </div>

            <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                <div class="d-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-heading"></i> Article Title
                        </label>
                        <input type="text" class="form-input" name="title" placeholder="Enter article title" required>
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
                        <i class="fas fa-align-left"></i> Content
                    </label>
                    <textarea name="description" class="form-textarea" placeholder="Write your article content..." rows="6" required></textarea>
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
                        <i class="fas fa-paper-plane"></i> Publish Article
                    </button>
                </div>
            </form>
        </div>

          <!-- Notifications Modal -->
          <div class="modal fade" id="notificationsModal" tabindex="-1" role="dialog" aria-labelledby="notificationsModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="notificationsModalLabel">Notifications</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body notifications-container">
                  <?php 
                  $notifications = $articleObj->getNotifications($_SESSION['user_id']);
                  if (count($notifications) > 0) {
                    foreach ($notifications as $notification) {
                      $unreadClass = $notification['is_read'] ? '' : 'unread';
                      echo '<div class="notification-item ' . $unreadClass . '" data-id="' . $notification['notification_id'] . '">';
                      echo '<p>' . $notification['message'] . '</p>';
                      echo '<small>' . $notification['created_at'] . '</small>';
                      echo '</div>';
                    }
                  } else {
                    echo '<p>No notifications</p>';
                  }
                  ?>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
              </div>
            </div>
          </div>

          <div class="display-4 mb-3">Your Articles</div>
          <p class="text-muted">Double click on an article to edit it</p>
          <?php $articles = $articleObj->getArticlesByUserID($_SESSION['user_id']); ?>
          <?php foreach ($articles as $article) { ?>
          <div class="card mt-4 shadow article-card articleCard">
            <div class="card-header">
              <h3 class="article-title"><?php echo $article['title']; ?></h3>
            </div>
            <div class="card-body">
              <div class="article-meta">
                <strong><?php echo $article['username'] ?></strong> - <?php echo $article['created_at']; ?>
                <?php if (!empty($article['category_name'])) { ?>
                  <span class="badge badge-primary"><?php echo htmlspecialchars($article['category_name']); ?></span>
                <?php } ?>
              </div>
              <?php if (!empty($article['image_path'])) { ?>
                <div class="mt-3">
                  <img src="../<?php echo $article['image_path']; ?>" alt="Article Image" class="article-image">
                </div>
              <?php } ?>
              <div class="article-excerpt">
                <?php echo $article['content']; ?>
              </div>
              <div class="text-right mt-3">
                <form class="deleteArticleForm d-inline">
                  <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
                  <input type="submit" class="btn btn-outline deleteArticleBtn" value="Delete">
                </form>
              </div>
              <div class="updateArticleForm d-none mt-4">
                <h4>Edit the article</h4>
                <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                  <div class="form-group mt-4">
                    <label class="form-label">Title</label>
                    <input type="text" class="form-control" name="title" value="<?php echo $article['title']; ?>">
                  </div>
                  <div class="form-group">
                    <label class="form-label">Content</label>
                    <textarea name="description" class="form-control"><?php echo $article['content']; ?></textarea>
                  </div>
                  <div class="form-group">
                    <label for="category" class="form-label">Category:</label>
                    <select name="category_id" class="form-control">
                      <option value="">-- Select Category --</option>
                      <?php 
                      $categories = $categoryObj->getCategories();
                      foreach ($categories as $cat) { 
                        $selected = ($article['category_id'] == $cat['category_id']) ? 'selected' : '';
                      ?>
                        <option value="<?php echo $cat['category_id']; ?>" <?php echo $selected; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="article_image" class="form-label">Update Image (optional)</label>
                    <input type="file" class="form-control-file" id="article_image" name="article_image">
                    <?php if (!empty($article['image_path'])) { ?>
                      <small class="form-text text-muted">Current image: <?php echo $article['image_path']; ?></small>
                    <?php } ?>
                  </div>
                  <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                  <input type="submit" class="btn float-right mt-4" name="editArticleBtn" value="Update Article">
                </form>
              </div>
            </div>
          </div>  
          <?php } ?> 
        </div>
      </div>
    </div>
    </div> <!-- Close main-content div -->
    <script>
      $('.articleCard').on('dblclick', function (event) {
        var updateArticleForm = $(this).find('.updateArticleForm');
        updateArticleForm.toggleClass('d-none');
      });

      $('.deleteArticleForm').on('submit', function (event) {
        event.preventDefault();
        var formData = {
          article_id: $(this).find('.article_id').val(),
          deleteArticleBtn: 1
        }
        if (confirm("Are you sure you want to delete this article?")) {
          $.ajax({
            type:"POST",
            url: "core/handleForms.php",
            data:formData,
            success: function (data) {
              if (data) {
                location.reload();
              }
              else{
                alert("Deletion failed");
              }
            }
          })
        }
      });

      // Mark notification as read when clicked
      $('.notification-item').on('click', function() {
        var notificationId = $(this).data('id');
        var notificationItem = $(this);
        
        $.ajax({
          type: "POST",
          url: "core/handleForms.php",
          data: {
            notification_id: notificationId,
            markNotificationAsReadBtn: 1
          },
          success: function(data) {
            if (data) {
              notificationItem.removeClass('unread');
            }
          }
        });
      });

      // Count unread notifications
      function updateNotificationBadge() {
        var unreadCount = $('.notification-item.unread').length;
        if (unreadCount > 0) {
          $('.notification-badge').text(unreadCount);
          $('.notification-badge').show();
        } else {
          $('.notification-badge').hide();
        }
      }
      
      // Initial update
      updateNotificationBadge();
    </script>
    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
    
    <!-- Sidebar toggle script for mobile -->
    <script>
      $(document).ready(function() {
        $('.sidebar-toggle').on('click', function() {
          $('.sidebar').toggleClass('active');
          $('.main-content').toggleClass('sidebar-active');
        });
      });
    </script>
  </body>
</html>
