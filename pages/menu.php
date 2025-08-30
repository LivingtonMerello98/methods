<?php
//menu.php
require_once(__DIR__ . '/../db.php'); 
require_once(__DIR__ . '/../class/user.php');
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: signin.php");
    exit;
}
$user = $_SESSION['user'];

if (!$user->isLogged()) {
    header("Location: signin.php");
    exit;
}

if (isset($_POST['logout'])) {
    $user->logout();
    $_SESSION['user'] = $user;
    header("Location: signin.php");
    exit;
}

require_once(__DIR__ . '/../components/head.php');
require_once(__DIR__ . '/../components/header.php');
?>


  <div class="d-flex">
    <!-- Sidebar -->
    <?php require_once(__DIR__ . '/../components/sidebar.php'); ?>
    <!-- Main content -->
    <main class="p-4" style="flex-grow: 1; overflow-x: auto; position: relative;">
<body>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <?php require_once(__DIR__ . '/../components/sidebar.php'); ?>
        <main class="p-4" style="flex-grow: 1; overflow-x: auto; position: relative;">
          <div class="col-md-12 text-center">
            <h1 class="mb-4 text-capitalize">Benvenuto, <?php echo htmlspecialchars($user->getNomeCompleto()); ?>!</h1>
            <p class="lead">Sei loggato come <strong><?php echo htmlspecialchars($user->getUsername()); ?></strong>.</p>

            <form method="POST" class="mt-4">
              <button type="submit" name="logout" class="btn btn-outline-danger btn-sm">Logout</button>
            </form>
          </div>
        </main>  
    </div>
  </div>
</body>

