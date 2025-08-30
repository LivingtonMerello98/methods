<?php
require_once(__DIR__ . '/../class/user.php');
session_start();
require_once(__DIR__ . '/../db.php');

if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = new User();
}

$user = $_SESSION['user'];
$error = false;

$messaggio = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['user'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($user->login($username, $password)) {
        $_SESSION['user'] = $user;
        header("Location: menu.php");
        exit;
    } else {
        $error = true;
        $messaggio = "Credenziali errate. Riprova.";

    }
}
require_once(__DIR__ . '/../components/head.php');
?>
<body>
  <?php if ($error): ?>
    <div id="login-error" class="alert alert-danger text-center mx-auto my-3 w-75" role="alert" style="transition: opacity 0.5s ease;">
      <i class="bi bi-info-circle me-2"></i> <?= htmlspecialchars($messaggio) ?>
    </div>
    <script>
      setTimeout(() => {
        const alert = document.getElementById('login-error');
        if (alert) {
          alert.style.opacity = '0';
          setTimeout(() => alert.remove(), 500);
        }
      }, 2000);
    </script>
  <?php endif; ?>

  <div class="container">
    <div class="row justify-content-center align-items-center vh-100">
      <div class="col-12 col-sm-8 col-md-6 col-lg-4">
        <div class="text-center mb-4">
          <img src="../resources/logo.png" alt="Logo" class="img-fluid mb-5" style="max-width: 180px;">
          <h4 class="fw-bold mt-3">Accedi al tuo account</h4>
        </div>

        <form method="POST" action="signin.php" novalidate>
          <div class="mb-3">
            <!-- modifica validazione @ -->
            <label for="user" class="form-label">Mail *</label>
            <input type="text" class="form-control" id="user" name="user" required>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password *</label>
            <input type="password" class="form-control" id="password" name="password" required>
          </div>

          <div class="mb-4 form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember">
            <label class="form-check-label" for="remember">Ricordami</label>
          </div>

          <button type="submit" class="btn btn-dark btn-sm w-100">Accedi</button>
        </form>

        <p class="text-center mt-3 small">
          Non hai un account? <a href="signup.php">clicca qui</a>.
        </p>
      </div>
    </div>
  </div>
</body>