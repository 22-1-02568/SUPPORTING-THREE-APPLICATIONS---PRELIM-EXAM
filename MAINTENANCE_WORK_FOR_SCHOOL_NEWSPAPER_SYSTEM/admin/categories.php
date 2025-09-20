<?php
date_default_timezone_set('Asia/Manila');

require_once 'classloader.php';

$user = new User();
$category = new Category();

// Check if user is logged in and is admin
if (!$user->isLoggedIn() || !$user->isAdmin()) {
    header('Location: login.php');
    exit();
}

// Handle category operations
$message = '';
$error = '';
$edit_category = null;

// Check if editing a category
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_category = $category->getCategories($_GET['edit']);
    if (!$edit_category) {
        $error = 'Category not found.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_category':
                $name = trim($_POST['name'] ?? '');
                $description = trim($_POST['description'] ?? '');
                
                if (empty($name)) {
                    $error = 'Category name is required.';
                } elseif ($category->categoryNameExists($name)) {
                    $error = 'Category name already exists.';
                } else {
                    if ($category->createCategory($name, $description)) {
                        $message = 'Category added successfully!';
                    } else {
                        $error = 'Failed to add category.';
                    }
                }
                break;
                
            case 'edit_category':
                $category_id = intval($_POST['category_id'] ?? 0);
                $name = trim($_POST['name'] ?? '');
                $description = trim($_POST['description'] ?? '');
                
                if (empty($name)) {
                    $error = 'Category name is required.';
                } else {
                    // Check if category name exists for other categories
                    if ($category->categoryNameExists($name, $category_id)) {
                        $error = 'Category name already exists for another category.';
                    } else {
                        if ($category->updateCategory($category_id, $name, $description)) {
                            $message = 'Category updated successfully!';
                            $edit_category = null; // Clear edit mode
                        } else {
                            $error = 'Failed to update category.';
                        }
                    }
                }
                break;
                
            case 'delete_category':
                $category_id = intval($_POST['category_id'] ?? 0);
                
                // Check if category has articles
                $article_count = $category->getArticleCount($category_id);
                if ($article_count > 0) {
                    $error = 'Cannot delete category with articles. Please reassign articles first.';
                } else {
                    if ($category->deleteCategory($category_id)) {
                        $message = 'Category deleted successfully!';
                    } else {
                        $error = 'Failed to delete category.';
                    }
                }
                break;
        }
    }
}

// Get all categories
$categories = $category->getCategories();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Categories</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .form-box { 
            background: white; 
            padding: 20px; 
            margin-bottom: 20px; 
            border-radius: 15px;
            box-shadow: 0 4px 8px var(--shadow-color);
        }
        .success { 
            color: var(--success-color); 
            margin: 10px 0; 
        }
        .error { 
            color: var(--error-color); 
            margin: 10px 0; 
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <?php if ($message): ?>
                    <div class="alert alert-success mt-3"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-error mt-3"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <!-- Add/Edit Category -->
                <div class="card mb-4 mt-4">
                    <div class="card-header">
                        <h3><?php echo $edit_category ? 'Edit Category' : 'Add New Category'; ?></h3>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="<?php echo $edit_category ? 'edit_category' : 'add_category'; ?>">
                            <?php if ($edit_category): ?>
                                <input type="hidden" name="category_id" value="<?php echo $edit_category['category_id']; ?>">
                            <?php endif; ?>
                            <div class="form-group">
                                <label class="form-label">Category Name:</label>
                                <input type="text" class="form-control" name="name" value="<?php echo $edit_category ? htmlspecialchars($edit_category['name']) : ''; ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Description:</label>
                                <textarea name="description" class="form-control" rows="3"><?php echo $edit_category ? htmlspecialchars($edit_category['description']) : ''; ?></textarea>
                            </div>
                            <div class="form-group text-right">
                                <button type="submit" class="btn"><?php echo $edit_category ? 'Update Category' : 'Add Category'; ?></button>
                                <?php if ($edit_category): ?>
                                    <a href="categories.php" class="btn btn-outline">Cancel</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Categories List -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h3>All Categories</h3>
                    </div>
                    <div class="card-body">
                        <?php if (empty($categories)): ?>
                            <p>No categories found.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Description</th>
                                            <th>Articles</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($categories as $cat): ?>
                                            <?php $article_count = $category->getArticleCount($cat['category_id']); ?>
                                            <tr>
                                                <td><strong><?php echo htmlspecialchars($cat['name']); ?></strong></td>
                                                <td><?php echo htmlspecialchars($cat['description'] ?: '-'); ?></td>
                                                <td><?php echo $article_count; ?> articles</td>
                                                <td>
                                                    <a href="categories.php?edit=<?php echo $cat['category_id']; ?>" class="btn btn-sm">Edit</a>
                                                    <?php if ($article_count == 0): ?>
                                                        <form method="POST" style="display: inline;">
                                                            <input type="hidden" name="action" value="delete_category">
                                                            <input type="hidden" name="category_id" value="<?php echo $cat['category_id']; ?>">
                                                            <button type="submit" class="btn btn-outline btn-sm" onclick="return confirm('Are you sure you want to delete this category?')">Delete</button>
                                                        </form>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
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
