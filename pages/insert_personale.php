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

require_once(__DIR__ . '/../components/logica_insert.php');
require_once(__DIR__ . '/../components/head.php');
require_once(__DIR__ . '/../components/header.php');
?>


<body style="overflow-x: hidden;">
    <div class="d-flex">
        <?php require_once(__DIR__ . '/../components/sidebar.php'); ?>
        <main class="p-4" style="flex-grow: 1; overflow-x: auto; height:93vh">
            <div class="container-full" style="overflow-y:auto">
                <?php if ($messaggio): ?>
                    <div class="alert alert-info"><?= $messaggio ?></div>
                <?php endif; ?>
                <div class="py-4 mx-4">
                    <h4 class="mb-3">Nuova Anagrafica Personale</h4>
                    <h6>Form Personale</h6>
                </div>

                <form method="POST" action="" class="card shadow-sm border-0 p-4">

                    <div class="row mb-4"> 
                        <div class="col-md-12">
                            <label class="form-label mb-3">Inquadramento</label>
                            <?php if (!empty($inquadramenti)) : ?>
                                <?php foreach ($inquadramenti as $inq) : ?>
                                    <div class="form-check">
                                        <input class="form-check-input"
                                            type="radio"               
                                            name="id_inquadramento"    
                                            value="<?= $inq['id'] ?>"
                                            id="inquadramento<?= $inq['id'] ?>">
                                        <label class="form-check-label" for="inquadramento<?= $inq['id'] ?>">
                                            <?= $inq['descrizione'] ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- fase 2 -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Mansione</label>
                            <select class="form-select" name="id_mansione">
                                <option value="">Seleziona mansione</option>
                                <?php foreach ($mansioni as $mansione) : ?>
                                    <option value="<?= $mansione['id'] ?>"><?= $mansione['label'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Matricola Enpals</label>
                            <input type="text" class="form-control" name="matricola_enpals">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Aliquota</label>
                            <select class="form-select" name="id_aliquota">
                                <option value="">Seleziona aliquota</option>
                                <?php foreach ($aliquote as $aliquota) : ?>
                                    <option value="<?= $aliquota['id'] ?>"><?= $aliquota['label'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-3">
                            <label class="form-label">Nome</label>
                            <input type="text" class="form-control" name="nome">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Cognome</label>
                            <input type="text" class="form-control" name="cognome">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Codice Fiscale</label>
                            <input type="text" class="form-control" name="cod_fisc">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Fatturazione</label>
                            <select class="form-select" name="id_fatturazione">
                                <option value="">Seleziona fatturazione</option>
                                <?php foreach ($fatturazioni as $f) : ?>
                                    <option value="<?= $f['id'] ?>"><?= $f['label'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Partita IVA</label>
                            <input type="text" class="form-control" name="partita_iva">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Licenza Commerciale</label>
                            <input type="text" class="form-control" name="trade_licence">
                        </div>
                    </div>
                    <!-- al momento non vengono passati -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Foto CI fronte</label>
                            <input type="file" class="form-control" name="foto_CIR">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Foto CI retro</label>
                            <input type="file" class="form-control" name="foto_CIF">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Data di nascita</label>
                            <input type="date" class="form-control" name="data_nascita">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Luogo di nascita</label>
                            <input type="text" class="form-control" name="luogo_nascita">
                        </div>
                        <!-- tabella in attesa -->
                        <div class="col-md-4">
                            <label class="form-label">Provincia di Nascita</label>
                            <select class="form-select" name="id_prov_nascita">
                                <option value="">Seleziona provincia</option>
                                <?php foreach ($citta_data as $provincia): ?>
                                    <option value="<?= $provincia['id'] ?>">
                                        <?= $provincia['provincia'] ?> (<?= $provincia['sigla'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Cittadinanza</label>
                            <select class="form-select" name="id_cittadinanza">
                                <option value="">Seleziona cittadinanza</option>
                                <?php foreach ($cittadinanze as $c) : ?>
                                    <option value="<?= $c['id'] ?>"><?= $c['label'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Residenza</label>
                            <select class="form-select" name="id_residenza">
                                <option value="">Seleziona una Residenza</option>
                                <?php foreach ($cittadinanze as $c) : ?>
                                    <option value="<?= $c['id'] ?>"><?= $c['label'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Paese Cittadinanza Estera</label>
                            <input type="text" class="form-control" name="paese_cittadinanza_estera">
                        </div>
                        <div class="col-md-1">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="iscrizione_aire" value="1" id="iscrizione_aire">
                                <label class="form-check-label" for="iscrizione_aire">Iscrizione Aire</label>
                            </div>
                        </div>
                    </div>

                    <!-- id_operabilità - Select -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Operatività</label>
                            <select class="form-select" name="id_operativita">
                                <option value="">Seleziona operatività</option>
                                <?php foreach ($operativita_list as $op) : ?>
                                    <option value="<?= $op['id'] ?>"><?= $op['label'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Sede di Lavoro</label>
                            <input type="text" class="form-control" name="sede_di_lavoro">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-3">
                            <label class="form-label">Indirizzo Residenza Estera</label>
                            <input type="text" class="form-control" name="indirizzo_residenza_estera">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Indirizzo Domicilio Italia</label>
                            <input type="text" class="form-control" name="indirizzo_domicilio_ita">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Indirizzo Residenza Italia</label>
                            <input type="text" class="form-control" name="indirizzo_res_ita">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Civico Residenza Italia</label>
                            <input type="text" class="form-control" name="civico_res_ita">
                        </div>
                    </div>


                    <!-- civico_res_fls - Input text -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Città Residenza Italia</label>
                            <select class="form-select" name="id_citta_res_ita">
                                <option value="">Seleziona città</option>
                                <?php foreach ($citta_data as $item) : ?>
                                    <option value="<?= $item['id'] ?>"><?= $item['citta'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Provincia Residenza Italia</label>
                            <select class="form-select" name="id_prov_res_ita">
                                <option value="">Seleziona provincia</option>
                                <?php foreach ($citta_data as $item) : ?>
                                    <option value="<?= $item['id'] ?>"><?= $item['provincia'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Cap Residenza Italia</label>
                            <select class="form-select" name="id_cap_res_ita">
                                <option value="">Seleziona cap</option>
                                <?php foreach ($cap_list as $cap) : ?>
                                    <option value="<?= $cap['id'] ?>"><?= $cap['label'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- id_prefix_num - Select -->
                    <div class="row mb-4">
                        <div class="col-md-2">
                            <label class="form-label">Prefisso Telefonico</label>
                            <select class="form-select" name="id_prefix_num">
                                <option value="">Seleziona prefisso</option>
                                <?php foreach ($prefix_list as $prefix) : ?>
                                    <option value="<?= $prefix['id'] ?>"><?= $prefix['label'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Telefono</label>
                            <input type="text" class="form-control" name="telefono">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="mail">
                        </div>
                    </div>

                    <!-- iban - Input text -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">IBAN</label>
                            <input type="text" class="form-control" name="iban">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Swift/BIC</label>
                            <input type="text" class="form-control" name="swift_bic">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <label class="form-label">Note Alimentari</label>
                            <textarea class="form-control" name="note_alimentari" rows="3"></textarea>
                        </div>
                    </div>

                    <!-- note_altro - Textarea -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <label class="form-label">Altre Note</label>
                            <textarea class="form-control" name="note_altro" rows="3"></textarea>
                        </div>
                    </div>

                    <!-- consenso - Checkbox -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="consenso" value="1" id="consenso">
                                <label class="form-check-label" for="consenso">Consenso</label>
                            </div>
                        </div>
                    </div> 
                    
                    <p>nota per me* fine form per tabella personale</p>
                    <hr>
                    <h6>Form Dipendenti extra-eu</h6>

                    <div class="row mb-4">
                        <div class="col-md-3">
                            <label class="form-label">Numero permesso di soggiorno</label>
                            <input type="text" class="form-control" name="num_p_soggiorno">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Data di Scadenza</label>
                            <input type="date" class="form-control" name="data_scadenza">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Luogo di rilascio</label>
                            <input type="text" class="form-control" name="luogo_rilascio">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Motivo di rilascio</label>
                            <input type="text" class="form-control" name="motivo_rilascio">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Foto permesso soggiorno fronte</label>
                            <input type="file" class="form-control" name="foto_permesso_fronte">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Foto permesso soggiorno retro</label>
                            <input type="file" class="form-control" name="foto_permesso_retro">
                        </div>
                    </div>
                    <p>nota per me* fine form per tabella dipendenti extra eu</p>
                    <hr>
                    <h6>Form Dipendenti minorenni</h6>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <label class="form-label">Dati tutore legale 1</label>
                            <textarea class="form-control" name="dati_tutore_legale_1" rows="3"></textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Dati tutore legale 2</label>
                            <textarea class="form-control" name="dati_tutore_legale_2" rows="3"></textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">contatto tutore legale</label>
                            <input type="text" class="form-control" name="contatto_tutore">
                        </div>
                    </div>

                    <div class="col-md-12 d-flex justify-content-center">
                        <button type="submit" class="btn btn-success col-md-4" name="insert_personale">Salva Anagrafica</button>
                    </div> 
                </form>
            </div>
        </main>    
    </div>
</body>
<script src="../components/logiche_input.js"></script>