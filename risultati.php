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

    </style>
</head>
<body>
    <?php include 'scr/header.php'; ?>
    <?PHP
      $Connessione=mysqli_connect("localhost","root","","scuola");
      if($Connessione)
        {
        echo("<h3>Sei connesso al database scuola </h3>");
        }
      else
        {
        echo("<h3>Attenzione! Non sei connesso al database scuola </h3>");
        }
      $a=$_POST["residenza"];

      $query="                 
      SELECT studente.nome, studente.cognome
      from studente
      where studente.residenza='$a'
      ";

      $Risultato=mysqli_query($Connessione,$query);
      if($Risultato)
        {
        echo("<h3>Query impostata correttamente </h3>");
        }
      else
        {
        echo("<h3>Errore di impostazione nella query</h3>");
        }
    ?>

    <main>
      Trovati 1 risultati
      <br>
      <br>
      <div class="card">
        <img src="scr/default.jpg" width="150" class="imgCard">
        <div class="slot1">
          <div class="fild1">Nome</div>
          <div>Gianmarco</div>
        </div>
        <div class="slot2">
          <div class="fild1">Cognome</div>
          <div>Rossini</div>
        </div>
        <div class="slot3">
          <div class="fild1">Sesso</div>
          <div>M</div>
        </div>
        <div class="slot4">
          <div class="fild1">Data di Nascita</div>
          <div>13/09/2026</div>
        </div>
        <div class="slot5">
          <div class="fild1">Residenza</div>
          <div>Roma</div>
        </div>
        <div class="slot6">
          <div class="fild1">Telefono/Cellulare</div>
          <div>333 455 8657</div>
        </div>
        <div class="slot7">
          <div class="fild1">Email</div>
          <div>Gianmarco.rossini26@gmail.com</div>
        </div>
        <div class="slot8">
          <div class="fild1">Codice Fiscale</div>
          <div>RSSGMR26P13H501X</div>
        </div>
      </div>

    </main>
</body>
</html>
