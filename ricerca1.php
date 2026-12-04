<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ricerca studenti</title>
     <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background-color: rgb(255, 255, 209);
            margin: 0px;
        }
        main{
            padding-inline: 60px;
            padding-block: 30px;
        }
        .card{
            background-image: url(scr/tesserino.png);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            aspect-ratio: 3/2;
            width: 460px;
            height: 300px;
            border-radius: 23px;
            box-shadow: 0px 0px 7px 0px rgba(0, 0, 0, 1);
            color: #0d3969;
        }
        .imgCard{
            position: relative;
            top: 45px;
            left: 20px;
        }
        .fild1{
            font-size: 14px;
            font-style: italic;
            font-weight: bold;
        }
        .slot1{
            position: relative;
            top: -110px;
            left: 190px;
        }
        .slot2{
            position: relative;
            top: -145px;
            left: 320px;
        }
        .slot3{
            position: relative;
            top: -135px;
            left: 190px;
        }
        .slot4{
            position: relative;
            top: -170px;
            left: 320px;
        }
        .slot5{
            position: relative;
            top: -155px;
            left: 190px;
        }
        .slot6{
            position: relative;
            top: -190px;
            left: 320px;
        }
        .slot7{
            position: relative;
            top: -175px;
            left: 190px;
        }
        .slot8{
            position: relative;
            top: -165px;
            left: 190px;
        }
        .ids {
            position: relative;
            bottom: 280px;
            right: -50px;
            font-size: 120px;
            opacity: 0.3;
            font-style: italic;
            z-index: 1000;
            text-align: right;
            width: 100px;
        }
    </style>
</head>
<body>
    <?php include 'scr/header.php'; ?>

    <?php

    // Connessione al database
    $Connessione = mysqli_connect("localhost", "root", "", "scuola");

    if (!$Connessione) {
        die("Errore di connessione al database");
    }

    // Recupero nome e cognome dal form
    $a = $_POST["nome"] ?? "";
    $b = $_POST["cognome"] ?? "";

    // Query SQL
    $query = "
        SELECT studente.nome,
               studente.cognome,
               studente.sesso,
               studente.data_di_nascita,
               studente.residenza,
               studente.telefono,
               studente.email,
               studente.codice_fiscale,
               studente.ids

        FROM studente

        WHERE studente.nome = '$a'
        AND studente.cognome = '$b'
    ";

    // Esecuzione query
    $Risultato = mysqli_query($Connessione, $query);

    if (!$Risultato) {
        die("Errore nella query: " . mysqli_error($Connessione));
    }

    // Numero di risultati
    $numeroRisultati = mysqli_num_rows($Risultato);

    ?>

    <main>

        Trovati <?php echo $numeroRisultati; ?> risultati

        <br>
        <br>

        <?php

        // Controllo se sono stati trovati studenti
        if ($numeroRisultati > 0) {

            // Recupero dei dati dello studente
            while ($studente = mysqli_fetch_assoc($Risultato)) {

        ?>

                <?php
                    $immagineDaMostrare = "scr/default.jpg"; // Valore predefinito

                    // Cerca nella cartella "scr" un file chiamato come l'ID con estensione immagine
                    $fileTrovati = glob(__DIR__ . "/scr/" . $ids . ".{jpg,jpeg,png,webp}", GLOB_BRACE);

                    if (!empty($fileTrovati)) {
                        // Prende il primo file trovato e ricava solo il nome (es. "123.png")
                        $immagineDaMostrare = "scr/" . basename($fileTrovati[0]);
                    }
                ?>

                <div class="card">
                    
                    <img src="<?php echo htmlspecialchars($immagineDaMostrare); ?>" width="150" class="imgCard">

                    <div class="slot1">
                        <div class="fild1">Nome</div>
                        <div><?php echo htmlspecialchars($studente["nome"]); ?></div>
                    </div>

                    <div class="slot2">
                        <div class="fild1">Cognome</div>
                        <div><?php echo htmlspecialchars($studente["cognome"]); ?></div>
                    </div>

                    <div class="slot3">
                        <div class="fild1">Sesso</div>
                        <div><?php echo htmlspecialchars($studente["sesso"]); ?></div>
                    </div>

                    <div class="slot4">
                        <div class="fild1">Data di Nascita</div>
                        <div>
                            <?php
                            echo date("d/m/Y", strtotime($studente["data_di_nascita"]));
                            ?>
                        </div>
                    </div>

                    <div class="slot5">
                        <div class="fild1">Residenza</div>
                        <div><?php echo htmlspecialchars($studente["residenza"]); ?></div>
                    </div>

                    <div class="slot6">
                        <div class="fild1">Telefono/Cellulare</div>
                        <div><?php echo htmlspecialchars($studente["telefono"]); ?></div>
                    </div>

                    <div class="slot7">
                        <div class="fild1">Email</div>
                        <div><?php echo htmlspecialchars($studente["email"]); ?></div>
                    </div>

                    <div class="slot8">
                        <div class="fild1">Codice Fiscale</div>
                        <div><?php echo htmlspecialchars($studente["codice_fiscale"]); ?></div>
                    </div>

                    <div class="ids"><?php echo htmlspecialchars($studente["ids"]); ?></div>

                </div>

                <br>

        <?php

            }

        } else {

            echo "<h3>Nessuno studente trovato</h3>";

        }

        // Chiusura connessione
        mysqli_close($Connessione);

        ?>

    </main>
</body>
</html>
