// Inquadramento (radio button)
const radiosInquadramento = document.querySelectorAll('input[name="id_inquadramento"]');

// Fase 2
const idMansione   = document.querySelector('select[name="id_mansione"]');
const idAliquota   = document.querySelector('select[name="id_aliquota"]');
const matricolaEnpals = document.querySelector('input[name="matricola_enpals"]');

// Dati personali
const nome         = document.querySelector('input[name="nome"]');
const cognome      = document.querySelector('input[name="cognome"]');
const codFisc      = document.querySelector('input[name="cod_fisc"]');
const idFatturazione = document.querySelector('select[name="id_fatturazione"]');
const partitaIVA   = document.querySelector('input[name="partita_iva"]');
const tradeLicence = document.querySelector('input[name="trade_licence"]');

// Documenti
const fotoCIR      = document.querySelector('input[name="foto_CIR"]');
const fotoCIF      = document.querySelector('input[name="foto_CIF"]');

// Nascita
const dataNascita  = document.querySelector('input[name="data_nascita"]');
const luogoNascita = document.querySelector('input[name="luogo_nascita"]');
const idProvNascita= document.querySelector('select[name="id_prov_nascita"]');

// Cittadinanza / Residenza
const idCittadinanza = document.querySelector('select[name="id_cittadinanza"]');
const idResidenza    = document.querySelector('select[name="id_residenza"]');
const paeseCittEstera= document.querySelector('input[name="paese_cittadinanza_estera"]');
const iscrizioneAire = document.querySelector('input[name="iscrizione_aire"]');

// Operatività
const idOperativita = document.querySelector('select[name="id_operativita"]');
const sedeLavoro    = document.querySelector('input[name="sede_di_lavoro"]');

// Indirizzi
const indirizzoResEstera = document.querySelector('input[name="indirizzo_residenza_estera"]');
const indirizzoDomIt     = document.querySelector('input[name="indirizzo_domicilio_ita"]');
const indirizzoResIta    = document.querySelector('input[name="indirizzo_res_ita"]');
const civicoResIta       = document.querySelector('input[name="civico_res_ita"]');
const idCittaResIta      = document.querySelector('select[name="id_citta_res_ita"]');
const idProvResIta       = document.querySelector('select[name="id_prov_res_ita"]');
const idCapResIta        = document.querySelector('select[name="id_cap_res_ita"]');

// Contatti
const idPrefixNum    = document.querySelector('select[name="id_prefix_num"]');
const telefono       = document.querySelector('input[name="telefono"]');
const email          = document.querySelector('input[name="mail"]');

// Banca
const iban           = document.querySelector('input[name="iban"]');
const swiftBic       = document.querySelector('input[name="swift_bic"]');

// Note
const noteAlimentari = document.querySelector('textarea[name="note_alimentari"]');
const noteAltro      = document.querySelector('textarea[name="note_altro"]');
const consenso       = document.querySelector('input[name="consenso"]');

// Dipendenti extra-EU
const numPSoggiorno  = document.querySelector('input[name="num_p_soggiorno"]');
const dataScadenza   = document.querySelector('input[name="data_scadenza"]');
const luogoRilascio  = document.querySelector('input[name="luogo_rilascio"]');
const motivoRilascio = document.querySelector('input[name="motivo_rilascio"]');
const fotoPermessoFr = document.querySelector('input[name="foto_permesso_fronte"]');
const fotoPermessoRe = document.querySelector('input[name="foto_permesso_retro"]');

// Dipendenti minorenni
const datiTutore1    = document.querySelector('textarea[name="dati_tutore_legale_1"]');
const datiTutore2    = document.querySelector('textarea[name="dati_tutore_legale_2"]');
const contattoTutore = document.querySelector('input[name="contatto_tutore"]');

// Bottone submit
const btnSubmit      = document.querySelector('button[name="insert_personale"]');



// Metti tutti i campi in un array (esclusi i radio dell'inquadramento)
const allFields = [
    idMansione, idAliquota, matricolaEnpals,
    nome, cognome, codFisc, idFatturazione, partitaIVA, tradeLicence,
    fotoCIR, fotoCIF,
    dataNascita, luogoNascita, idProvNascita,
    idCittadinanza, idResidenza, paeseCittEstera, iscrizioneAire,
    idOperativita, sedeLavoro,
    indirizzoResEstera, indirizzoDomIt, indirizzoResIta, civicoResIta, 
    idCittaResIta, idProvResIta, idCapResIta,
    idPrefixNum, telefono, email,
    iban, swiftBic,
    noteAlimentari, noteAltro, consenso,
    numPSoggiorno, dataScadenza, luogoRilascio, motivoRilascio, fotoPermessoFr, fotoPermessoRe,
    datiTutore1, datiTutore2, contattoTutore,
    btnSubmit
];

// Funzione che nasconde tutti i campi
function hideAllFields() {
    allFields.forEach(el => {
        if (el) {
            el.closest(".col-md-4, .col-md-6, .col-md-12, .row, div")?.style.setProperty("display", "none", "important");
        }
    });
}

//nascondo i campi al caricamento della pagina
hideAllFields();

radiosInquadramento.forEach(radio => {
    radio.addEventListener("change", () => {
        const value = radio.value; 
        const label = document.querySelector(`label[for="${radio.id}"]`).textContent.trim();
        console.log("Hai scelto:", value, "-", label);    

        // Nascondo sempre tutto
        hideAllFields();
        // Se seleziono 1 o 2 mostro i campi richiesti
        if (value === "1" || value === "2") {
            [
                idMansione, idAliquota, matricolaEnpals,
                nome, cognome, codFisc,
                fotoCIR, fotoCIF,
                dataNascita, luogoNascita
            ].forEach(el => {
                if (el) {
                    el.closest(".col-md-4, .col-md-6, .col-md-12, .row, div")
                        ?.style.removeProperty("display");
                }
            });

            //larghezza colonna input
            if (idMansione) {
                const wrapper = idMansione.closest(".col-md-4, .col-md-6, .col-md-12, .row, div");
                if (wrapper) {
                    wrapper.style.removeProperty("display");
                    wrapper.classList.remove("col-md-4", "col-md-6", "col-md-12");
                    wrapper.classList.add("col-md-6");
                }
            }

        }else if(value === "3" || value === "4" || value === "5"){
            //manca base operativa
            [
                idMansione, idAliquota,
                nome, cognome, codFisc,
                fotoCIR, fotoCIF,
                dataNascita, luogoNascita
            ].forEach(el => {
                if (el) {
                    el.closest(".col-md-4, .col-md-6, .col-md-12, .row, div")
                        ?.style.removeProperty("display");
                }
            });
        }
    });
});


