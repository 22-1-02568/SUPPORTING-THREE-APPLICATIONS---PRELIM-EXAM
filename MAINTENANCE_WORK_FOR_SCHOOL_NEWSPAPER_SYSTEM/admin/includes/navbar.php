
<link rel="stylesheet" href="../assets/css/style.css">


<div class="sidebar-toggle d-md-none">
  <i class="fas fa-bars"></i>
</div>


<div class="sidebar">
  <div class="sidebar-header">
    <h3>Admin Panel</h3>
  </div>
  <ul class="sidebar-menu">
    <li>
      <a href="index.php">
        <i class="fas fa-home"></i> Dashboard
      </a>
    </li>
    <li>
      <a href="articles_from_students.php">
        <i class="fas fa-clipboard-list"></i> Pending Articles
      </a>
    </li>
    <li>
      <a href="articles_submitted.php">
        <i class="fas fa-newspaper"></i> Articles Submitted
      </a>
    </li>
    <li>
      <a href="categories.php">
        <i class="fas fa-tags"></i> Categories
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
