<?php
session_start();
require_once 'classloader.php';

if (isset($_SESSION['user_id'])) {
    $userObj->logout();
    header("Location: login.php");
    exit();
} else {
    header("Location: login.php");
    exit();
}
?>
