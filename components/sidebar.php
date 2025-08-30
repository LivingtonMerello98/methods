<?php
require_once(__DIR__ . '/../db.php'); 
require_once(__DIR__ . '/../class/user.php');

?>

<nav id="sidebar" class="bg-dark text-white p-3 col-md-2 sidebar-collapsed" style="min-height: calc(100vh - 53px); transition: width 0.3s;">
    <ul class="nav flex-column py-5 gap-3">
        <li class="nav-item">
            <a class="nav-link text-white d-flex align-items-center gap-2" href="menu.php">
                <div class="nav-link text-white d-flex align-items-center gap-3">
                    <i class="bi bi-house-door-fill fs-5"></i> <span>Home</span>
                </div>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link text-white d-flex align-items-center gap-2" href="personale_tabella.php">
                <div class="nav-link text-white d-flex align-items-center gap-3">
                    <i class="bi bi-table fs-5"></i> <span>tabelle</span>
                </div>
            </a>
        </li>
        <?php
          if($user->get_role() === "1"){
        ?>
        <li class="nav-item">
            <a class="nav-link text-white d-flex align-items-center gap-2" href="utenti.php">
                <div class="nav-link text-white d-flex align-items-center gap-3">
                    <i class="bi bi-people-fill fs-5"></i> <span>Utenti</span>
                </div>
            </a>
        </li>
        <?php
        }  
        ?>
        <li class="nav-item">
            <a class="nav-link text-white d-flex align-items-center gap-2" href="insert_personale.php">
                <div class="nav-link text-white d-flex align-items-center gap-3">
                    <i class="bi bi-person-plus-fill fs-5"></i> <span>Nuova Anagrafica</span>
                </div>
            </a>
        </li>
    </ul>
    <hr/>
    <ul class="nav flex-column py-5 gap-3">

        <li class="nav-item">
            <a class="nav-link text-white d-flex align-items-center gap-2" href="menu.php">
                <div class="nav-link text-white d-flex align-items-center gap-3">
                    <i class="bi bi-person-circle"></i>
                    <span class="text-capitalize"><?php echo htmlspecialchars($user->getNomeCompleto()); ?></span>
                </div>
            </a>
        </li>

    </ul>
</nav>
   

<script>
    document.getElementById('sidebarToggle').addEventListener('click', function () {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('sidebar-collapsed');
    });
</script>
