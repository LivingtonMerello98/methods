<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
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

$messaggio = "";

// Creazione o modifica
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $nome = $mysqli->real_escape_string(trim($_POST['nome']));
    $cognome = $mysqli->real_escape_string(trim($_POST['cognome']));

    $username = $mysqli->real_escape_string(trim($_POST['user']));
    $password = $mysqli->real_escape_string(trim($_POST['password']));
    $type = intval($_POST['type']);

    if ($id > 0) {
        $query = "UPDATE user SET nome='$nome', cognome='$cognome', user='$username', type=$type";
        if (!empty($password)) {
            $query .= ", password='$password'";
        }
        $query .= " WHERE id=$id";
        $mysqli->query($query);
        $messaggio = "Utente aggiornato.";
    } else {
        if ($nome && $cognome && $username && $password) {
            $mysqli->query("INSERT INTO user (nome, cognome, user, password, type) VALUES ('$nome', '$cognome', '$username', '$password', $type)");
            $messaggio = "Utente creato.";
        } else {
            $messaggio = "Tutti i campi sono obbligatori.";
        }
    }   
}

// Eliminazione
if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);
    $mysqli->query("DELETE FROM user WHERE id = $deleteId");
    $messaggio = "Utente eliminato.";
}
// Recupero utenti
$id_user = $user->get_id();
$resUtenti = $mysqli->query("SELECT * FROM user WHERE id <> $id_user ORDER BY cognome, nome");
$utenti = $resUtenti->fetch_all(MYSQLI_ASSOC);

// Recupero dati utente da modificare
$editUser = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);

    if ($editId === $user->get_id()) {
        header("Location: gestione_utenti.php");
        exit;
    }

    $resEdit = $mysqli->query("SELECT * FROM user WHERE id = $editId");
    if ($resEdit && $resEdit->num_rows === 1) {
        $editUser = $resEdit->fetch_assoc();
    }
}

require_once(__DIR__ . '/../components/head.php');
require_once(__DIR__ . '/../components/header.php');
?>

<body style="overflow-x: hidden;">
<div class="d-flex">
    <?php require_once(__DIR__ . '/../components/sidebar.php'); ?>
    <main class="p-4" style="flex-grow: 1; overflow-x: auto;">
        <div class="container-fluid">
            <h4 class="mb-4 mx-4">Gestione Utenti</h4>

            <?php if (!empty($messaggio)): ?>
                <div id="flash-message" class="alert alert-success position-absolute start-50 translate-middle-x mt-3" style="z-index: 10; transition: opacity 0.5s ease; top:30px">
                    <i class="bi bi-info-circle me-2"></i> <?= $messaggio ?>
                </div>
            <?php endif; ?>
            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    const flashMessage = document.getElementById("flash-message");
                    if (flashMessage) {
                        setTimeout(() => {
                            flashMessage.style.transition = "opacity 0.5s ease";
                            flashMessage.style.opacity = 0;
                            setTimeout(() => flashMessage.remove(), 500); 
                        }, 3000); 
                    }
                });
            </script>


            <!-- Form -->
            <form method="POST" class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <input type="hidden" name="id" value="<?= $editUser['id'] ?? '' ?>">

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Nome</label>
                            <input type="text" name="nome" class="form-control"
                                   value="<?= isset($editUser) ? htmlspecialchars($editUser['nome']) : '' ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Cognome</label>
                            <input type="text" name="cognome" class="form-control"
                                   value="<?= isset($editUser) ? htmlspecialchars($editUser['cognome']) : '' ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="user" class="form-control" autocomplete="off"
                                   value="<?= isset($editUser) ? htmlspecialchars($editUser['user']) : '' ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">
                                Password <?= isset($editUser) ? '(lascia vuoto per non modificarla)' : '' ?>
                            </label>
                            <input type="password" name="password" class="form-control" autocomplete="new-password" <?= isset($editUser) ? '' : 'required' ?>>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Ruolo</label>
                            <select name="type" class="form-select">
                                <option value="0" <?= isset($editUser) && $editUser['type'] == 0 ? 'selected' : '' ?>>Utente</option>
                                <option value="1" <?= isset($editUser) && $editUser['type'] == 1 ? 'selected' : '' ?>>Admin</option>
                            </select>
                        </div>
                        <div class="col-md-9 d-flex align-items-end justify-content-start gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle me-1"></i>
                                <?= isset($editUser) ? 'Aggiorna Utente' : 'Crea Utente' ?>
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Lista utenti -->
            <h5 class="mb-3">Utenti Registrati</h5>
            <div class="table-responsive" style="overflow-y: auto;max-height: 600px; width: 100%;">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-secondary">
                    <tr>
                        <th>Nome</th>
                        <th>Username</th>
                        <th>Ruolo</th>
                        <th class="text-center">Azioni</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($utenti as $u): ?>
                        <tr>
                            <td><?= htmlspecialchars($u['nome'] . ' ' . $u['cognome']) ?></td>
                            <td><?= htmlspecialchars($u['user']) ?></td>
                            <td><?= $u['type'] == 1 ? 'Admin' : 'Utente' ?></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="?edit=<?= $u['id'] ?>" class="btn btn-outline-secondary btn-sm" title="Modifica utente">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button"
                                            class="btn btn-outline-danger btn-sm"
                                            title="Elimina utente"
                                            data-bs-toggle="modal"
                                            data-bs-target="#confirmDeleteModal"
                                            data-user-id="<?= $u['id'] ?>"
                                            data-user-name="<?= htmlspecialchars($u['nome'] . ' ' . $u['cognome']) ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>

        <!-- Modal Conferma Eliminazione Utente -->
        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form method="GET">
                    <input type="hidden" name="delete" id="deleteUserId">
                    <div class="modal-content">

                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title" id="confirmDeleteModalLabel">Conferma Eliminazione</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Chiudi"></button>
                        </div>

                        <div class="modal-body">
                            <p>Sei sicuro di voler eliminare l'utente <strong id="userNameToDelete"></strong>?</p>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                            <button type="submit" class="btn btn-danger">Elimina</button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const confirmDeleteModal = document.getElementById('confirmDeleteModal');
            confirmDeleteModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const userId = button.getAttribute('data-user-id');
                const userName = button.getAttribute('data-user-name');

                document.getElementById('deleteUserId').value = userId;
                document.getElementById('userNameToDelete').textContent = userName;
            });
        });
    </script>
</div>
</body>
