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
    <title>My Articles - Student Portal</title>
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
        .request-access-btn {
            background: linear-gradient(135deg, var(--info), var(--info-dark));
            color: white;
            border: none;
        }
        .request-access-btn:hover {
            background: linear-gradient(135deg, var(--info-dark), var(--info-darker));
        }
        .request-access-btn:disabled {
            background: var(--muted);
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="d-flex justify-between align-center">
                <div>
                    <h1><i class="fas fa-file-alt"></i> My Articles</h1>
                    <p>Manage your articles and collaborate with others</p>
                </div>
                <div class="d-flex align-center gap-3">
                    <button class="btn btn-outline" data-toggle="modal" data-target="#notificationsModal">
                        <i class="fas fa-bell"></i> Notifications
                        <span class="notification-badge" style="display: none;"></span>
                    </button>
                    <button class="btn btn-outline" data-toggle="modal" data-target="#editRequestsModal">
                        <i class="fas fa-exchange-alt"></i> Edit Requests
                        <span class="edit-requests-badge" style="display: none;"></span>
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
                <a href="articles_submitted.php" class="active">
                    <i class="fas fa-file-alt"></i> My Articles
                </a>
                <a href="shared_articles.php">
                    <i class="fas fa-share-alt"></i> Shared Articles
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

          
          <div class="modal fade" id="editRequestsModal" tabindex="-1" role="dialog" aria-labelledby="editRequestsModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="editRequestsModalLabel">Edit Requests</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <ul class="nav nav-tabs" id="editRequestsTabs" role="tablist">
                    <li class="nav-item">
                      <a class="nav-link active" id="received-tab" data-toggle="tab" href="#received" role="tab" aria-controls="received" aria-selected="true">Received</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="sent-tab" data-toggle="tab" href="#sent" role="tab" aria-controls="sent" aria-selected="false">Sent</a>
                    </li>
                  </ul>
                  <div class="tab-content" id="editRequestsTabContent">
                    <div class="tab-pane fade show active" id="received" role="tabpanel" aria-labelledby="received-tab">
                      <?php 
                      $receivedRequests = $articleObj->getEditRequestsForAuthor($_SESSION['user_id'], 'pending');
                      if (count($receivedRequests) > 0) {
                        foreach ($receivedRequests as $request) {
                          echo '<div class="card mt-2">';
                          echo '<div class="card-body">';
                          echo '<h5 class="card-title">' . $request['title'] . '</h5>';
                          echo '<p class="card-text">Request from: ' . $request['requester_name'] . '</p>';
                          echo '<p class="card-text"><small class="text-muted">Requested on: ' . $request['created_at'] . '</small></p>';
                          echo '<button class="btn btn-success btn-sm approve-request" data-id="' . $request['request_id'] . '">Approve</button> ';
                          echo '<button class="btn btn-danger btn-sm reject-request" data-id="' . $request['request_id'] . '">Reject</button>';
                          echo '</div>';
                          echo '</div>';
                        }
                      } else {
                        echo '<p class="mt-3">No pending edit requests received.</p>';
                      }
                      ?>
                    </div>
                    <div class="tab-pane fade" id="sent" role="tabpanel" aria-labelledby="sent-tab">
                      <?php 
                      $sentRequests = $articleObj->getEditRequestsByUser($_SESSION['user_id']);
                      if (count($sentRequests) > 0) {
                        foreach ($sentRequests as $request) {
                          $statusClass = '';
                          $statusText = '';
                          
                          switch ($request['status']) {
                            case 'pending':
                              $statusClass = 'text-warning';
                              $statusText = 'Pending';
                              break;
                            case 'approved':
                              $statusClass = 'text-success';
                              $statusText = 'Approved';
                              break;
                            case 'rejected':
                              $statusClass = 'text-danger';
                              $statusText = 'Rejected';
                              break;
                          }
                          
                          echo '<div class="card mt-2">';
                          echo '<div class="card-body">';
                          echo '<h5 class="card-title">' . $request['title'] . '</h5>';
                          echo '<p class="card-text">Author: ' . $request['author_name'] . '</p>';
                          echo '<p class="card-text">Status: <span class="' . $statusClass . '">' . $statusText . '</span></p>';
                          echo '<p class="card-text"><small class="text-muted">Requested on: ' . $request['created_at'] . '</small></p>';
                          echo '</div>';
                          echo '</div>';
                        }
                      } else {
                        echo '<p class="mt-3">No edit requests sent.</p>';
                      }
                      ?>
                    </div>
                  </div>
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

          <div class="display-4 mt-5 mb-3">Other Articles</div>
          <p class="text-muted">You can request edit access to these articles</p>
          <?php 
          $allArticles = $articleObj->getActiveArticles();
          $otherArticles = array_filter($allArticles, function($article) {
            return $article['author_id'] != $_SESSION['user_id'];
          });
          
          if (count($otherArticles) > 0) {
            foreach ($otherArticles as $article) { 
          ?>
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
                <button class="btn request-edit-btn" data-id="<?php echo $article['article_id']; ?>">Request Edit Access</button>
              </div>
            </div>
          </div>
          <?php 
            }
          } else {
            echo '<p>No other articles available.</p>';
          }
          ?>
        </div>
      </div>
    </div>
    </div> 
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

     
      $('.request-edit-btn').on('click', function() {
        var articleId = $(this).data('id');
        var button = $(this);
        
        $.ajax({
          type: "POST",
          url: "core/handleForms.php",
          data: {
            article_id: articleId,
            createEditRequestBtn: 1
          },
          success: function(data) {
            if (data) {
              button.prop('disabled', true);
              button.text('Request Sent');
              alert('Edit request sent successfully!');
            } else {
              alert('You have already requested edit access to this article.');
            }
          }
        });
      });

      
      $('.approve-request').on('click', function() {
        var requestId = $(this).data('id');
        var card = $(this).closest('.card');
        
        $.ajax({
          type: "POST",
          url: "core/handleForms.php",
          data: {
            request_id: requestId,
            status: 'approved',
            updateEditRequestStatusBtn: 1
          },
          success: function(data) {
            if (data) {
              card.fadeOut();
              alert('Edit request approved!');
            } else {
              alert('Failed to approve edit request.');
            }
          }
        });
      });

      
      $('.reject-request').on('click', function() {
        var requestId = $(this).data('id');
        var card = $(this).closest('.card');
        
        $.ajax({
          type: "POST",
          url: "core/handleForms.php",
          data: {
            request_id: requestId,
            status: 'rejected',
            updateEditRequestStatusBtn: 1
          },
          success: function(data) {
            if (data) {
              card.fadeOut();
              alert('Edit request rejected!');
            } else {
              alert('Failed to reject edit request.');
            }
          }
        });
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
