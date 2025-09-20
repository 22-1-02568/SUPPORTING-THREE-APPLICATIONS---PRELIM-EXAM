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
    <title>Shared Articles - Student Portal</title>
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
        .shared-badge {
            background: linear-gradient(135deg, var(--warning), var(--warning-dark));
            color: white;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="d-flex justify-between align-center">
                <div>
                    <h1><i class="fas fa-share-alt"></i> Shared Articles</h1>
                    <p>Articles shared with you for collaboration</p>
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
                <a href="articles_submitted.php">
                    <i class="fas fa-file-alt"></i> My Articles
                </a>
                <a href="shared_articles.php" class="active">
                    <i class="fas fa-share-alt"></i> Shared Articles
                </a>
            </div>
        </nav>

        <!-- Quick Stats -->
        <div class="dashboard-grid">
            <div class="stats-card">
                <div class="stats-number">
                    <?php
                    $sharedArticles = $articleObj->getSharedArticles($_SESSION['user_id']);
                    echo count($sharedArticles);
                    ?>
                </div>
                <div class="stats-label">Shared Articles</div>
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
                    $notifications = $articleObj->getNotifications($_SESSION['user_id']);
                    $unreadCount = 0;
                    foreach ($notifications as $notification) {
                        if (!$notification['is_read']) $unreadCount++;
                    }
                    echo $unreadCount;
                    ?>
                </div>
                <div class="stats-label">Unread Notifications</div>
            </div>
        </div>

        <!-- Page Description -->
        <div class="card fade-in">
            <div class="card-header">
                <h2><i class="fas fa-info-circle"></i> About Shared Articles</h2>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    <i class="fas fa-share-alt"></i> These are articles that you have been granted edit access to by their authors.
                    You can view, edit, and collaborate on these articles. Any changes you make will be visible to the original author.
                </p>
                <p class="text-muted">
                    <i class="fas fa-lightbulb"></i> You can request edit access to other articles from the "Other Articles" section on your Articles page.
                </p>
            </div>
        </div>

          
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

          <?php 
          $sharedArticles = $articleObj->getSharedArticles($_SESSION['user_id']);
          
          if (count($sharedArticles) > 0) {
            foreach ($sharedArticles as $article) { 
          ?>
          <div class="card mt-4 shadow article-card articleCard">
            <div class="card-header">
              <h3 class="article-title"><?php echo $article['title']; ?></h3>
            </div>
            <div class="card-body">
              <div class="article-meta">
                <strong>Author: <?php echo $article['username'] ?></strong> - <?php echo $article['created_at']; ?>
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
              <div class="text-right mt-3">
                <button class="btn edit-shared-article-btn">Edit Article</button>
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
          <?php 
            }
          } else {
            echo '<div class="alert alert-info mt-4">You do not have edit access to any articles yet. You can request edit access from the "Other Articles" section on the Articles page.</div>';
          }
          ?>
        </div>
      </div>
    </div>
    
    <script>
      $('.edit-shared-article-btn').on('click', function() {
        var updateArticleForm = $(this).closest('.card-body').find('.updateArticleForm');
        updateArticleForm.toggleClass('d-none');
        
        if (updateArticleForm.hasClass('d-none')) {
          $(this).text('Edit Article');
        } else {
          $(this).text('Cancel Edit');
        }
      });

      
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

      
      function updateNotificationBadge() {
        var unreadCount = $('.notification-item.unread').length;
        if (unreadCount > 0) {
          $('.notification-badge').text(unreadCount);
          $('.notification-badge').show();
        } else {
          $('.notification-badge').hide();
        }
      }
      
      
      updateNotificationBadge();
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
    
    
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
