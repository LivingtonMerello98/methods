<?php
require_once(__DIR__ . '/../db.php');
require_once(__DIR__ . '/../class/user.php');
session_start();


$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['user'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $nome     = trim($_POST['nome'] ?? '');
    $cognome  = trim($_POST['cognome'] ?? '');

    if (!$username || !$password || !$nome || !$cognome) {
        $error = "Tutti i campi sono obbligatori.";
    } else {
        $stmt = $mysqli->prepare("SELECT id FROM user WHERE user = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "L'username è già registrato.";
        } else {
            // type a 0
            $stmt = $mysqli->prepare("INSERT INTO user (user, password, type, nome, cognome) VALUES (?, ?, 0, ?, ?)");
            $stmt->bind_param("ssss", $username, $password, $nome, $cognome);
            if ($stmt->execute()) {
                $success = true;
            } else {
                $error = "Errore durante la registrazione. Riprova.";
            }
        }
        $stmt->close();
    }
}
require_once(__DIR__ . '/../components/head.php');

?>
<body>
  <div class="container">
    <?php if ($error): ?>
      <div class="alert alert-danger text-center my-3"><?= htmlspecialchars($error) ?></div>
    <?php elseif ($success): ?>
      <div class="alert alert-success text-center my-3">
        Registrazione completata con successo! <a href="signin.php">Accedi ora</a>.
      </div>
    <?php endif; ?>

    <div class="row justify-content-center align-items-center vh-100">
      <div class="col-12 col-sm-8 col-md-6 col-lg-4">

        <div class="text-center mb-4">
          <img src="../resources/logo.png" alt="Logo" class="img-fluid mb-5" style="max-width: 180px;">
          <h4 class="fw-bold mt-3">Crea un account</h4>
        </div>

        <form method="POST" action="signup.php" novalidate>
          <div class="mb-3">
            <label for="nome" class="form-label">Nome *</label>
            <input type="text" class="form-control" id="nome" name="nome" required>
          </div>

          <div class="mb-3">
            <label for="cognome" class="form-label">Cognome *</label>
            <input type="text" class="form-control" id="cognome" name="cognome" required>
          </div>

          <div class="mb-3">
            <label for="user" class="form-label">User *</label>
            <input type="text" class="form-control" id="user" name="user" required>
          </div>

            <div class="mb-4 d-flex align-items-center">
                <label for="password" class="form-label me-2 mb-0">Password*</label>
                <input type="password" class="form-control flex-grow-1 me-2" id="password" name="password" required>
                <button type="button" class="btn btn-outline-secondary btn-sm" id="togglePassword">Mostra</button>
            </div>
            <script>
            const toggleBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');

            toggleBtn.addEventListener('click', () => {
                if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleBtn.textContent = 'Nascondi';
                } else {
                passwordInput.type = 'password';
                toggleBtn.textContent = 'Mostra';
                }
            });
            </script>

          <button type="submit" class="btn btn-dark btn-sm w-100">Registrati</button>
        </form>

        <p class="text-center mt-3 small">
          Hai già un account? <a href="signin.php">Accedi qui</a>.
        </p>

      </div>
    </div>
  </div>
</body>

