<?php  
require_once '../classloader.php';

if (isset($_POST['insertNewUserBtn'])) {
	$username = htmlspecialchars(trim($_POST['username']));
	$email = htmlspecialchars(trim($_POST['email']));
	$password = trim($_POST['password']);
	$confirm_password = trim($_POST['confirm_password']);

	if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {

		if ($password == $confirm_password) {

			if (!$userObj->usernameExists($username)) {

				if ($userObj->registerUser($username, $email, $password)) {
					header("Location: ../login.php");
				}

				else {
					$_SESSION['message'] = "An error occured with the query!";
					$_SESSION['status'] = '400';
					header("Location: ../register.php");
				}
			}

			else {
				$_SESSION['message'] = $username . " as username is already taken";
				$_SESSION['status'] = '400';
				header("Location: ../register.php");
			}
		}
		else {
			$_SESSION['message'] = "Please make sure both passwords are equal";
			$_SESSION['status'] = '400';
			header("Location: ../register.php");
		}
	}
	else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../register.php");
	}
}

if (isset($_POST['loginUserBtn'])) {
	$email = trim($_POST['email']);
	$password = trim($_POST['password']);

	if (!empty($email) && !empty($password)) {

		if ($userObj->loginUser($email, $password)) {
			header("Location: ../index.php");
		}
		else {
			$_SESSION['message'] = "Username/password invalid";
			$_SESSION['status'] = "400";
			header("Location: ../login.php");
		}
	}

	else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../login.php");
	}

}

if (isset($_GET['logoutUserBtn'])) {
	$userObj->logout();
	header("Location: ../index.php");
}

if (isset($_POST['insertArticleBtn'])) {
	$title = $_POST['title'];
	$description = $_POST['description'];
	$author_id = $_SESSION['user_id'];
	$category_id = !empty($_POST['category_id']) ? $_POST['category_id'] : null;
	$image_path = null;
	
	
	if (isset($_FILES['article_image']) && $_FILES['article_image']['error'] == 0) {
		$allowed = array('jpg', 'jpeg', 'png', 'gif');
		$filename = $_FILES['article_image']['name'];
		$ext = pathinfo($filename, PATHINFO_EXTENSION);
		
		if (in_array(strtolower($ext), $allowed)) {
			$upload_dir = '../../uploads/';
			
			
			if (!file_exists($upload_dir)) {
				mkdir($upload_dir, 0777, true);
			}
			
			$new_filename = uniqid() . '.' . $ext;
			$destination = $upload_dir . $new_filename;
			
			if (move_uploaded_file($_FILES['article_image']['tmp_name'], $destination)) {
				$image_path = 'uploads/' . $new_filename;
			}
		}
	}
	
	if ($articleObj->createArticle($title, $description, $author_id, $category_id, $image_path)) {
		header("Location: ../index.php");
	}
}

if (isset($_POST['editArticleBtn'])) {
	$title = $_POST['title'];
	$description = $_POST['description'];
	$article_id = $_POST['article_id'];
	$category_id = !empty($_POST['category_id']) ? $_POST['category_id'] : null;
	$image_path = null;
	
	
	if (isset($_FILES['article_image']) && $_FILES['article_image']['error'] == 0) {
		$allowed = array('jpg', 'jpeg', 'png', 'gif');
		$filename = $_FILES['article_image']['name'];
		$ext = pathinfo($filename, PATHINFO_EXTENSION);
		
		if (in_array(strtolower($ext), $allowed)) {
			$upload_dir = '../../uploads/';
			
			
			if (!file_exists($upload_dir)) {
				mkdir($upload_dir, 0777, true);
			}
			
			$new_filename = uniqid() . '.' . $ext;
			$destination = $upload_dir . $new_filename;
			
			if (move_uploaded_file($_FILES['article_image']['tmp_name'], $destination)) {
				$image_path = 'uploads/' . $new_filename;
			}
		}
	}
	
	if ($image_path) {
		if ($articleObj->updateArticle($article_id, $title, $description, $category_id, $image_path)) {
			header("Location: ../articles_submitted.php");
		}
	} else {
		if ($articleObj->updateArticle($article_id, $title, $description, $category_id)) {
			header("Location: ../articles_submitted.php");
		}
	}
}

if (isset($_POST['deleteArticleBtn'])) {
	$article_id = $_POST['article_id'];
	echo $articleObj->deleteArticle($article_id);
}

if (isset($_POST['deleteArticleAndNotifyBtn'])) {
	$article_id = $_POST['article_id'];
	$admin_id = $_SESSION['user_id'];
	echo $articleObj->deleteArticleAndNotify($article_id, $admin_id);
}

if (isset($_POST['updateArticleVisibility'])) {
	$article_id = $_POST['article_id'];
	$status = $_POST['status'];
	echo $articleObj->updateArticleVisibility($article_id,$status);
}

if (isset($_POST['markNotificationAsReadBtn'])) {
	$notification_id = $_POST['notification_id'];
	echo $articleObj->markNotificationAsRead($notification_id);
}

if (isset($_POST['updateEditRequestStatusBtn'])) {
	$request_id = $_POST['request_id'];
	$status = $_POST['status'];
	echo $articleObj->updateEditRequestStatus($request_id, $status);
}
