<?php
$query_inquadramento = "SELECT id, descrizione FROM inquadramento";
$result_inquadramento = $mysqli->query($query_inquadramento);

$inquadramenti = [];
if ($result_inquadramento && $result_inquadramento->num_rows > 0) {
    while ($row = $result_inquadramento->fetch_assoc()) {
        $inquadramenti[] = [
            'id' => (int)$row['id'],
            'descrizione' => htmlspecialchars($row['descrizione'])
        ];
    }
}

$query_mansione = "SELECT id, descrizione_it, descrizione_eng FROM mansione";
$result_mansione = $mysqli->query($query_mansione);

$mansioni = [];
if ($result_mansione && $result_mansione->num_rows > 0) {
    while ($row = $result_mansione->fetch_assoc()) {
        $mansioni[] = [
            'id' => (int)$row['id'],
            'label' => htmlspecialchars($row['descrizione_it'] . ' - ' . $row['descrizione_eng'])
        ];
    }
}

$query_aliquota = "SELECT id, aliquota FROM aliquota";
$result_aliquota = $mysqli->query($query_aliquota);

$aliquote = [];
if ($result_aliquota && $result_aliquota->num_rows > 0) {
    while ($row = $result_aliquota->fetch_assoc()) {
        $aliquote[] = [
            'id' => (int)$row['id'],
            'label' => htmlspecialchars($row['aliquota'])
        ];
    }
}

$query_fatturazione = "SELECT id, fatturazione FROM fatturazione";
$result_fatturazione = $mysqli->query($query_fatturazione);

$fatturazioni = [];
if ($result_fatturazione && $result_fatturazione->num_rows > 0) {
    while ($row = $result_fatturazione->fetch_assoc()) {
        $fatturazioni[] = [
            'id' => (int)$row['id'],
            'label' => htmlspecialchars($row['fatturazione'])
        ];
    }
}

$query_cittadinanza = "SELECT id, area_commerciale FROM cittadinanza_residenza";
$result_cittadinanza = $mysqli->query($query_cittadinanza);

$cittadinanze = [];
if ($result_cittadinanza && $result_cittadinanza->num_rows > 0) {
    while ($row = $result_cittadinanza->fetch_assoc()) {
        $cittadinanze[] = [
            'id' => (int)$row['id'],
            'label' => htmlspecialchars($row['area_commerciale'])
        ];
    }
}

$query_operativita = "SELECT id, op FROM operativita";
$result_operativita = $mysqli->query($query_operativita);

$operativita_list = [];
if ($result_operativita && $result_operativita->num_rows > 0) {
    while ($row = $result_operativita->fetch_assoc()) {
        $operativita_list[] = [
            'id' => (int)$row['id'],
            'label' => htmlspecialchars($row['op'])
        ];
    }
}

$query_citta = "SELECT id, regione, provincia, sigla, citta FROM citta_provincia";
$result_citta = $mysqli->query($query_citta);

$citta_data = [];
if ($result_citta && $result_citta->num_rows > 0) {
    while ($row = $result_citta->fetch_assoc()) {
        $citta_data[] = [
            'id' => (int)$row['id'],
            'citta' => htmlspecialchars($row['citta']),
            'provincia' => htmlspecialchars($row['provincia']),
            'sigla' => htmlspecialchars($row['sigla'])
        ];
    }
}

$query_cap = "SELECT id, cap FROM cap";
$result_cap = $mysqli->query($query_cap);

$cap_list = [];
if ($result_cap && $result_cap->num_rows > 0) {
    while ($row = $result_cap->fetch_assoc()) {
        $cap_list[] = [
            'id' => (int)$row['id'],
            'label' => htmlspecialchars($row['cap'])
        ];
    }
}

$query_prefix = "SELECT id, prefix FROM prefix";
$result_prefix = $mysqli->query($query_prefix);

$prefix_list = [];
if ($result_prefix && $result_prefix->num_rows > 0) {
    while ($row = $result_prefix->fetch_assoc()) {
        $prefix_list[] = [
            'id' => (int)$row['id'],
            'label' => htmlspecialchars($row['prefix'])
        ];
    }
}

function nullableInt($value) {
    return ($value === '' || $value === null) ? 'NULL' : (int)$value;
}

function nullableDate($value) {
    return ($value === '' || $value === null) ? 'NULL' : "'" . $value . "'";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['insert_personale'])) {
    var_dump($_POST);
    $errori = [];

    $id_inquadramento    = nullableInt($_POST['id_inquadramento'] ?? null);
    $id_mansione         = nullableInt($_POST['id_mansione'] ?? null);
    $id_aliquota         = nullableInt($_POST['id_aliquota'] ?? null);
    $id_fatturazione     = nullableInt($_POST['id_fatturazione'] ?? null);
    $id_prov_nascita     = nullableInt($_POST['id_prov_nascita'] ?? null);
    $id_cittadinanza     = nullableInt($_POST['id_cittadinanza'] ?? null);
    $id_residenza        = nullableInt($_POST['id_residenza'] ?? null);
    $iscrizione_aire     = nullableInt($_POST['iscrizione_aire'] ?? null);
    $id_operativita      = nullableInt($_POST['id_operativita'] ?? null);
    $id_citta_res_ita    = nullableInt($_POST['id_citta_res_ita'] ?? null);
    $id_prov_res_ita     = nullableInt($_POST['id_prov_res_ita'] ?? null);
    $id_cap_res_ita      = nullableInt($_POST['id_cap_res_ita'] ?? null);
    $id_prefix_num       = nullableInt($_POST['id_prefix_num'] ?? null);
    $consenso            = nullableInt($_POST['consenso'] ?? null);

    $matricola_enpals    = $mysqli->real_escape_string($_POST['matricola_enpals'] ?? '');
    $nome                = $mysqli->real_escape_string($_POST['nome'] ?? '');
    $cognome             = $mysqli->real_escape_string($_POST['cognome'] ?? '');
    $cod_fisc            = $mysqli->real_escape_string($_POST['cod_fisc'] ?? '');
    $partita_iva         = $mysqli->real_escape_string($_POST['partita_iva'] ?? '');
    $trade_licence       = $mysqli->real_escape_string($_POST['trade_licence'] ?? '');
    $data_nascita = nullableDate($_POST['data_nascita'] ?? null);    
    $luogo_nascita       = $mysqli->real_escape_string($_POST['luogo_nascita'] ?? '');
    $paese_cittadinanza_estera = $mysqli->real_escape_string($_POST['paese_cittadinanza_estera'] ?? '');
    $sede_di_lavoro      = $mysqli->real_escape_string($_POST['sede_di_lavoro'] ?? '');
    $indirizzo_residenza_estera = $mysqli->real_escape_string($_POST['indirizzo_residenza_estera'] ?? '');
    $indirizzo_domicilio_ita    = $mysqli->real_escape_string($_POST['indirizzo_domicilio_ita'] ?? '');
    $civico_res_ita      = $mysqli->real_escape_string($_POST['civico_res_ita'] ?? '');
    $telefono            = $mysqli->real_escape_string($_POST['telefono'] ?? '');
    $mail                = $mysqli->real_escape_string($_POST['mail'] ?? '');
    $iban                = $mysqli->real_escape_string($_POST['iban'] ?? '');
    $swift_bic           = $mysqli->real_escape_string($_POST['swift_bic'] ?? '');
    $note_alimentari     = $mysqli->real_escape_string($_POST['note_alimentari'] ?? '');
    $note_altro          = $mysqli->real_escape_string($_POST['note_altro'] ?? '');
    $indirizzo_res_ita   = $mysqli->real_escape_string($_POST['indirizzo_res_ita'] ?? '');


    $query_personale = "INSERT INTO 
                personale (
                id_inquadramento,
                id_mansione, 
                matricola_enpals,
                id_aliquota,
                nome, 
                cognome,
                cod_fisc,
                id_fatturazione,
                partita_iva,
                trade_licence,
                data_nascita,
                luogo_nascita,
                id_prov_nascita,
                id_cittadinanza,
                id_residenza,
                paese_cittadinanza_estera,
                sede_di_lavoro,
                iscrizione_aire,
                id_operativita,
                indirizzo_residenza_estera,
                indirizzo_domicilio_ita,
                civico_res_ita,
                id_citta_res_ita,
                id_prov_res_ita,
                id_cap_res_ita,
                id_prefix_num,
                telefono,
                iban,
                swift_bic,
                note_alimentari,
                note_altro,
                consenso,
                mail,
                indirizzo_res_ita
                ) 
              VALUES (
              $id_inquadramento, 
              $id_mansione, 
              '$matricola_enpals',
              $id_aliquota,
              '$nome', 
              '$cognome', 
              '$cod_fisc',
              $id_fatturazione,
              '$partita_iva',
              '$trade_licence',
              $data_nascita,
              '$luogo_nascita',
              $id_prov_nascita,
              $id_cittadinanza,
              $id_residenza,
              '$paese_cittadinanza_estera',
              '$sede_di_lavoro',
              $iscrizione_aire,
              $id_operativita,
              '$indirizzo_residenza_estera',
              '$indirizzo_domicilio_ita',
              '$civico_res_ita',
              $id_citta_res_ita,
              $id_prov_res_ita,
              $id_cap_res_ita,
              $id_prefix_num,
              '$telefono',
              '$iban',
              '$swift_bic',
              '$note_alimentari',
              '$note_altro',
              $consenso,
              '$mail',
              '$indirizzo_res_ita'
              )";
            var_dump($query_personale);

    if (!$mysqli->query($query_personale)) {
        $errori[] = "Errore inserimento personale: " . $mysqli->error;
        return;
    }

    $id_persona = $mysqli->insert_id;

    if (!empty($_POST['num_p_soggiorno']) || !empty($_POST['data_scadenza']) || !empty($_POST['luogo_rilascio'])  || !empty($_POST['motivo_rilascio']) ){

        $num_p_soggiorno    = $mysqli->real_escape_string($_POST['num_p_soggiorno'] ?? '');
        $data_scadenza = nullableDate($_POST['data_scadenza'] ?? null);    
        $luogo_rilascio    = $mysqli->real_escape_string($_POST['luogo_rilascio'] ?? '');
        $motivo_rilascio    = $mysqli->real_escape_string($_POST['motivo_rilascio'] ?? '');

        $query_dipendente_extra_eu = "INSERT INTO 
                                    dipendente_extra_eu 
                                    (
                                    id_persona, 
                                    num_p_soggiorno,
                                    data_scadenza,
                                    luogo_rilascio,
                                    motivo_rilascio
                                    ) 
                                    VALUES 
                                    (
                                    $id_persona, 
                                    '$num_p_soggiorno',
                                    $data_scadenza,
                                    '$luogo_rilascio',
                                    '$motivo_rilascio'
                                    )";
        var_dump($query_dipendente_extra_eu);
        if (!$mysqli->query($query_dipendente_extra_eu)) {
            $errori[] = "Errore inserimento extra EU: " . $mysqli->error;
        }
    }

    if (!empty($_POST['dati_tutore_legale_1']) || !empty($_POST['dati_tutore_legale_2']) || !empty($_POST['contatto_tutore']) ){

        $dati_tutore_legale_1    = nullableInt($_POST['dati_tutore_legale_1'] ?? null);
        $dati_tutore_legale_2 = nullableDate($_POST['dati_tutore_legale_2'] ?? null);    
        $contatto_tutore    = nullableInt($_POST['contatto_tutore'] ?? null);

        $query_dipendente_minorenne = "INSERT INTO 
                                    dipendente_minorenne
                                    (
                                    id_persona, 
                                    dati_tutore_legale_1,
                                    dati_tutore_legale_2,
                                    contatto_tutore
                                    ) 
                                    VALUES 
                                    (
                                    $id_persona, 
                                    '$dati_tutore_legale_1',
                                    $dati_tutore_legale_2,
                                    '$contatto_tutore'
                                    )";
        var_dump($query_dipendente_minorenne);
        if (!$mysqli->query($query_dipendente_minorenne)) {
            $errori[] = "Errore inserimento extra EU: " . $mysqli->error;
        }
    }



    if (empty($errori)) {
        $_SESSION['messaggio'] = "Dati inseriti correttamente!";
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit;
    }
    

    // Se ci sono errori, mostro a video (senza redirect)
    if (!empty($errori)) {
        $messaggio = implode("<br>", $errori);
    }
}