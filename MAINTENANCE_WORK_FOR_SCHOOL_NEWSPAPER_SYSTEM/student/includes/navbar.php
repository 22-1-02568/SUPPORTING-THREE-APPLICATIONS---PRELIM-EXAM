
<link rel="stylesheet" href="../assets/css/style.css">


<div class="sidebar-toggle d-md-none">
  <i class="fas fa-bars"></i>
</div>


<div class="sidebar">
  <div class="sidebar-header">
    <h3>Student Panel</h3>
  </div>
  <ul class="sidebar-menu">
    <li>
      <a href="index.php">
        <i class="fas fa-home"></i> Home
      </a>
    </li>
    <li>
      <a href="articles_submitted.php">
        <i class="fas fa-newspaper"></i> Articles Submitted
      </a>
    </li>
    <li>
      <a href="shared_articles.php">
        <i class="fas fa-share-alt"></i> Shared Articles
      </a>
    </li>
    <li>
      <a href="#" data-toggle="modal" data-target="#editRequestsModal">
        <i class="fas fa-edit"></i> Edit Requests
        <?php 
        $pendingRequests = $articleObj->getEditRequestsForAuthor($_SESSION['user_id'], 'pending');
        if (count($pendingRequests) > 0) {
          echo '<span class="notification-badge">' . count($pendingRequests) . '</span>';
        }
        ?>
      </a>
    </li>
    <li>
      <a href="#" data-toggle="modal" data-target="#notificationsModal">
        <i class="fas fa-bell"></i> Notifications
        <?php 
        $unreadNotifications = $articleObj->getNotifications($_SESSION['user_id'], true);
        if (count($unreadNotifications) > 0) {
          echo '<span class="notification-badge">' . count($unreadNotifications) . '</span>';
        }
        ?>
      </a>
    </li>
    <li>
      <a href="core/handleForms.php?logoutUserBtn=1">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </li>
  </ul>
</div>


<div class="main-content">
