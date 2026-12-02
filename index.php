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
        .search_box{
            border-radius: 15px;
            max-width: 425px;
            padding: 15px;
            background-color: white;
            box-shadow: 0px 0px 5px 0px rgba(0, 0, 0, 1);
            transition: 0.1s linear;
        }
        .search_box:hover{
            transform: scale(1.02);
            background-color: #d0fbff;
            color: #004950;
              input{
                padding: 5px;
                border-radius: 5px;
                border: 2px solid #004950;
              }
        }

        label{
          font-size: 13px;
        }

        input{
          padding: 5px;
          border-radius: 5px;
          border: 2px solid black;
        }
        form{
          display: flex;
          flex-wrap: wrap;
          align-items: flex-end;
          gap: 5px;
        }
        .butFind{
          background-color: red;
          color: white;
          padding: 5px;
          border: solid 2px brown;
          border-radius: 5px;
          font-weight: bold;
        }
        .butFind:hover{
          background-color: rgb(241, 8, 8);
          border: solid 2px brown;
          cursor: pointer;
        }
    </style>
</head>
<body>
    <?php include 'scr/header.php'; ?>
    <main>
        <div class="search_box">
          <em>Ricerca tramite nominativo</em>
          <br>
          <br>
          <form method="post" action="risultato1.php">
            <div>
              <label>Nome:</label>
              <br>
              <input type="text" placeholder="Inserisci nome" name="nome" required>
            </div>
            <div>
              <label>Cognome:</label>
              <br>
              <input type="text" placeholder="Inserisci cognome" name="cognome" required>
            </div>
            <input class="butFind" style="width: 100%" type="submit" value="Cerca">
          </form> 
        </div>
        <br>
        <div class="search_box">
          <em>Ricerca tramite Codice Fiscale</em>
          <br>
          <br>
          <form method="post" action="risultato1.php">
            <input type="text" placeholder="Inserisci codice fiscale" name="codice_fiscale" required>
            <input class="butFind" type="submit" value="Cerca">
          </form>
        </div>
    </main>
</body>
</html>