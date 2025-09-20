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
    <title>Student Articles Management - Admin Panel</title>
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
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .status-pending {
            background-color: var(--warning);
            color: white;
        }
        .status-active {
            background-color: var(--success);
            color: white;
        }
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .edit-form {
            background: rgba(var(--primary-rgb), 0.02);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="d-flex justify-between align-center">
                <div>
                    <h1><i class="fas fa-file-alt"></i> Student Articles Management</h1>
                    <p>Review and manage articles submitted by students</p>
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
                <a href="articles_from_students.php" class="active">
                    <i class="fas fa-file-alt"></i> Student Articles
                </a>
                <a href="articles_submitted.php">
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
                    $articles = $articleObj->getArticles();
                    echo count($articles);
                    ?>
                </div>
                <div class="stats-label">Total Articles</div>
            </div>

            <div class="stats-card">
                <div class="stats-number">
                    <?php
                    $pendingCount = 0;
                    foreach ($articles as $article) {
                        if ($article['is_active'] == 0) $pendingCount++;
                    }
                    echo $pendingCount;
                    ?>
                </div>
                <div class="stats-label">Pending Review</div>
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
                <h2><i class="fas fa-plus-circle"></i> Submit New Article</h2>
                <p>Create and publish an article directly</p>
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

          <div class="display-4 mb-3">Pending Articles</div>
          <?php $articles = $articleObj->getArticles(); ?>
          <?php foreach ($articles as $article) { ?>
          <div class="card mt-4 shadow article-card">
            <div class="card-header">
              <h3 class="article-title"><?php echo $article['title']; ?></h3>
            </div>
            <div class="card-body">
              <div class="article-meta">
                <strong><?php echo $article['username'] ?></strong> - <?php echo $article['created_at']; ?>
                <?php if (!empty($article['category_name'])) { ?>
                  <span class="badge badge-primary"><?php echo htmlspecialchars($article['category_name']); ?></span>
                <?php } ?>
                <?php if ($article['is_active'] == 0) { ?>
                  <span class="badge badge-error">PENDING</span>
                <?php } ?>
                <?php if ($article['is_active'] == 1) { ?>
                  <span class="badge badge-secondary">ACTIVE</span>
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
              <div class="row mt-3">
                <div class="col-md-6">
                  <form class="updateArticleStatus">
                    <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
                    <div class="form-group">
                      <label for="is_active_select" class="form-label">Article Status:</label>
                      <select name="is_active" class="form-control is_active_select" article_id=<?php echo $article['article_id']; ?>>
                        <option value="">Select an option</option>
                        <option value="0" <?php echo $article['is_active'] == 0 ? 'selected' : ''; ?>>Pending</option>
                        <option value="1" <?php echo $article['is_active'] == 1 ? 'selected' : ''; ?>>Active</option>
                      </select>
                    </div>
                  </form>
                </div>
                <div class="col-md-6">
                  <div class="text-right" role="group">
                    <button class="btn edit-article-btn">Edit</button>
                    <button class="btn btn-outline delete-article-btn" data-id="<?php echo $article['article_id']; ?>">Delete</button>
                    <button class="btn btn-accent delete-notify-btn" data-id="<?php echo $article['article_id']; ?>">Delete & Notify</button>
                  </div>
                </div>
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
      // Edit article button
      $('.edit-article-btn').on('click', function() {
        var updateArticleForm = $(this).closest('.card-body').find('.updateArticleForm');
        updateArticleForm.toggleClass('d-none');
        
        if (updateArticleForm.hasClass('d-none')) {
          $(this).text('Edit');
        } else {
          $(this).text('Cancel');
        }
      });

      // Delete article button
      $('.delete-article-btn').on('click', function() {
        var articleId = $(this).data('id');
        var card = $(this).closest('.card');
        
        if (confirm("Are you sure you want to delete this article?")) {
          $.ajax({
            type: "POST",
            url: "core/handleForms.php",
            data: {
              article_id: articleId,
              deleteArticleBtn: 1
            },
            success: function(data) {
              if (data) {
                card.fadeOut();
              } else {
                alert("Deletion failed");
              }
            }
          });
        }
      });

      // Delete and notify button
      $('.delete-notify-btn').on('click', function() {
        var articleId = $(this).data('id');
        var card = $(this).closest('.card');
        
        if (confirm("Are you sure you want to delete this article? The author will be notified.")) {
          $.ajax({
            type: "POST",
            url: "core/handleForms.php",
            data: {
              article_id: articleId,
              deleteArticleAndNotifyBtn: 1
            },
            success: function(data) {
              if (data) {
                card.fadeOut();
              } else {
                alert("Deletion failed");
              }
            }
          });
        }
      });

      // Update article status
      $('.is_active_select').on('change', function(event) {
        event.preventDefault();
        var formData = {
          article_id: $(this).attr('article_id'),
          status: $(this).val(),
          updateArticleVisibility: 1
        }

        if (formData.article_id != "" && formData.status != "") {
          $.ajax({
            type: "POST",
            url: "core/handleForms.php",
            data: formData,
            success: function(data) {
              if (data) {
                location.reload();
              } else {
                alert("Visibility update failed");
              }
            }
          });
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
