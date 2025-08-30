<?php
require_once(__DIR__ . '/class/user.php');
session_start();

if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = new User();
}

$user = $_SESSION['user'];

if ($user->isLogged()) {
    header("Location: pages/menu.php");
    exit;
} else {
    header("Location: pages/signin.php");
    exit;
}
?>