<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . '/../db.php'); 
require_once(__DIR__ . '/../class/user.php');

session_start();

$messaggio = "";
if (isset($_SESSION['messaggio'])) {
    $messaggio = $_SESSION['messaggio'];
    unset($_SESSION['messaggio']);
}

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

$query = "SELECT * FROM personale";
$result = $mysqli->query($query);

if (!$result) {
    die("Errore nella query: " . $mysqli->error);
}

function safeHtml($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

require_once(__DIR__ . '/../components/head.php');
require_once(__DIR__ . '/../components/header.php');
?>

<body style="overflow-x: hidden;">
    <div class="d-flex">
        <?php require_once(__DIR__ . '/../components/sidebar.php'); ?>
        <main class="p-4" style="flex-grow: 1; overflow-x: auto; overflow-y: auto; height:calc(100vh - 60px)">            
            <section>
                <div class="container-fluid">
                    <div class="row mt-2">
                        <div class="col-md-12 mb-4">
                            <h3 class="mb-3">Elenco Completo Personale</h3>
                            <p class="text-secondary"><?= safeHtml($messaggio) ?></p>
                        </div>

                        <div id="tabella-record" class="table-responsive mb-5" style="overflow-y: auto; height: 708px; width: 100%;">
                            <table class="table table-hover table-bordered">
                                <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                    <tr>
                                        <th>id</th>
                                        <th>id_inquadramento</th>
                                        <th>id_mansione</th>
                                        <th>matricola_enpals</th>
                                        <th>id_aliquota</th>
                                        <th>nome</th>
                                        <th>cognome</th>
                                        <th>cod_fisc</th>
                                        <th>id_fatturazione</th>
                                        <th>partita_iva</th>
                                        <th>trade_licence</th>
                                        <th>foto_CIF</th>
                                        <th>foto_CIR</th>
                                        <th>data_nascita</th>
                                        <th>luogo_nascita</th>
                                        <th>id_prov_nascita</th>
                                        <th>id_cittadinanza</th>
                                        <th>id_residenza</th>
                                        <th>paese_cittadinanza_estera</th>
                                        <th>iscrizione_aire</th>
                                        <th>id_operativita</th>
                                        <th>sede_di_lavoro</th>
                                        <th>indirizzo_residenza_estera</th>
                                        <th>indirizzo_domicilio_ita</th>
                                        <th>indirizzo_res_ita</th>
                                        <th>civico_res_ita</th>
                                        <th>id_citta_res_ita</th>
                                        <th>id_prov_res_ita</th>
                                        <th>id_prefix_num</th>
                                        <th>telefono</th>
                                        <th>mail</th>
                                        <th>iban</th>
                                        <th>swift_bic</th>
                                        <th>note_alimentari</th>
                                        <th>note_altro</th>
                                        <th>consenso</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result->fetch_assoc()) : ?>
                                        <tr>
                                            <td><?= safeHtml($row['id']) ?></td>
                                            <td><?= safeHtml($row['id_inquadramento']) ?></td>
                                            <td><?= safeHtml($row['id_mansione']) ?></td>
                                            <td><?= safeHtml($row['matricola_enpals']) ?></td>
                                            <td><?= safeHtml($row['id_aliquota']) ?></td>
                                            <td><?= safeHtml($row['nome']) ?></td>
                                            <td><?= safeHtml($row['cognome']) ?></td>
                                            <td><?= safeHtml($row['cod_fisc']) ?></td>
                                            <td><?= safeHtml($row['id_fatturazione']) ?></td>
                                            <td><?= safeHtml($row['partita_iva']) ?></td>
                                            <td><?= safeHtml($row['trade_licence']) ?></td>
                                            <td><?= safeHtml($row['foto_CIF']) ?></td>
                                            <td><?= safeHtml($row['foto_CIR']) ?></td>
                                            <td><?= safeHtml($row['data_nascita']) ?></td>
                                            <td><?= safeHtml($row['luogo_nascita']) ?></td>
                                            <td><?= safeHtml($row['id_prov_nascita']) ?></td>
                                            <td><?= safeHtml($row['id_cittadinanza']) ?></td>
                                            <td><?= safeHtml($row['id_residenza']) ?></td>
                                            <td><?= safeHtml($row['paese_cittadinanza_estera']) ?></td>
                                            <td><?= safeHtml($row['iscrizione_aire']) ?></td>
                                            <td><?= safeHtml($row['id_operativita']) ?></td>
                                            <td><?= safeHtml($row['sede_di_lavoro']) ?></td>
                                            <td><?= safeHtml($row['indirizzo_residenza_estera']) ?></td>
                                            <td><?= safeHtml($row['indirizzo_domicilio_ita']) ?></td>
                                            <td><?= safeHtml($row['indirizzo_res_ita']) ?></td>
                                            <td><?= safeHtml($row['civico_res_ita']) ?></td>
                                            <td><?= safeHtml($row['id_citta_res_ita']) ?></td>
                                            <td><?= safeHtml($row['id_prov_res_ita']) ?></td>
                                            <td><?= safeHtml($row['id_prefix_num']) ?></td>
                                            <td><?= safeHtml($row['telefono']) ?></td>
                                            <td><?= safeHtml($row['mail']) ?></td>
                                            <td><?= safeHtml($row['iban']) ?></td>
                                            <td><?= safeHtml($row['swift_bic']) ?></td>
                                            <td><?= safeHtml($row['note_alimentari']) ?></td>
                                            <td><?= safeHtml($row['note_altro']) ?></td>
                                            <td><?= safeHtml($row['consenso']) ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>  
                </div>
            </section>
        </main>
    </div>
</body>
