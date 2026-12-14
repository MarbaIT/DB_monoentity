<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ricerca studenti</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: rgb(255, 255, 209);
            margin: 0;
        }

        main {
            padding-inline: 60px;
            padding-block: 30px;
        }

        .card {
            position: relative;
            background-image: url(scr/tesserino.png);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            width: 460px;
            height: 300px;
            box-sizing: border-box;

            border-radius: 23px;
            box-shadow: 0px 0px 7px 0px rgba(0, 0, 0, 1);
            color: #0d3969;

            overflow: hidden;
        }

        /* Contenitore dei dati */
        .cardContent {
            display: grid;
            grid-template-columns: 150px 120px 130px;
            grid-template-rows: repeat(4, 1fr);
            gap: 8px 15px;
            font-size: 13px;

            padding: 45px 20px 20px;
            position: relative;
            z-index: 2;
        }

        /* Immagine indipendente */
        .imgCard {
            position: absolute;
            top: 45px;
            left: 20px;

            width: 150px;
            max-height: 210px;

            object-fit: contain;
            object-position: top;

            z-index: 1;
        }

        .fild1 {
            font-size: 14px;
            font-style: italic;
            font-weight: bold;
        }

        .slot1 { grid-column: 2; grid-row: 1; }
        .slot2 { grid-column: 3; grid-row: 1; }

        .slot3 { grid-column: 2; grid-row: 2; }
        .slot4 { grid-column: 3; grid-row: 2; }

        .slot5 { grid-column: 2; grid-row: 3; }
        .slot6 { grid-column: 3; grid-row: 3; }

        .slot7 { grid-column: 2; grid-row: 4; }

        .slot8 { grid-column: 2; grid-row: 5; }
        .slot9 { grid-column: 3; grid-row: 5; }

        /* Numero identificativo */
        .ids {
            position: absolute;
            bottom: 10px;
            right: 300px;
            font-size: 120px;
            opacity: 0.4;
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
               studente.classe,
               studente.indirizzo,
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

        <br><br>

        <?php

        if ($numeroRisultati > 0) {

            while ($studente = mysqli_fetch_assoc($Risultato)) {

                $immagineDaMostrare = "scr/default.jpg";

                // Cerca l'immagine corrispondente all'ID
                $fileTrovati = glob(
                    __DIR__ . "/scr/" . $studente["ids"] . ".{jpg,jpeg,png,webp}",
                    GLOB_BRACE
                );

                if (!empty($fileTrovati)) {
                    $immagineDaMostrare = "scr/" . basename($fileTrovati[0]);
                }

        ?>

                <div class="card">

                    <!-- Immagine -->
                    <img
                        src="<?php echo htmlspecialchars($immagineDaMostrare); ?>"
                        class="imgCard"
                        alt="Foto studente"
                    >

                    <!-- Dati dello studente -->
                    <div class="cardContent">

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
                            <div style="text-transform: uppercase;"><?php echo htmlspecialchars($studente["codice_fiscale"]); ?></div>
                        </div>

                        <div class="slot9">
                            <div class="fild1">Classe</div>
                            <div style="text-transform: uppercase;"><?php echo htmlspecialchars($studente["classe"]); ?> <?php echo htmlspecialchars($studente["indirizzo"]); ?></div>
                        </div>

                    </div>

                    <!-- ID studente -->
                    <div class="ids">
                        <?php echo htmlspecialchars($studente["ids"]); ?>
                    </div>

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