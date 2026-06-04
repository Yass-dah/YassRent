<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Yass Rent - Noleggia la tua auto</title>
	<link rel="stylesheet" type="text/css" href="../stili/stili_contattaci.css">
</head>
<body>
    <?php
	    include 'connessione.php';
		
		$query=mysqli_query($conn,"SELECT * FROM sedi WHERE Id_sede=1");
		
	?>
    <div class="grid-container">
        <header class="item1">
            <img src="../immagini/loghi/logo_azienda.png" style="float:left">
			<?php
			    $riga=mysqli_fetch_array($query);
				
				echo "<h2>".$riga['Nome']."</h2>";
				echo "<ul>";
			    echo "<li>".$riga['Città']." ".$riga['CAP']."</li><br>";
				echo "<li>".$riga['Indirizzo']."</li><br><br>";
				echo "<li>✆ ".$riga['Telefono']."</li><br>";
				echo "<li>✉ ".$riga['Email']."</li>";
			    echo "</li>";
			?>
        </header>
        <nav class="item2">
            <ul class="a">
                <li><button onclick="location.href='../index.php'">HOME</button></li>
                <li><button onclick="location.href='auto_noleggio.php'">AUTO</button></li>
                <li><button onclick="location.href='azienda_noleggio.php'">AZIENDA</button></li>
                <li><button onclick="location.href='condizioni.php'">CONDIZIONI</button></li>
                <li><button onclick="location.href='contattaci.php'">CONTATTACI</button></li>
                <li><button class="riservata" onclick="location.href='login_area_riservata.php'">AREA RISERVATA</button></li>
	        </ul>
        </nav> 
        <content class="item4">
		    <h2>CONTATTACI</h2>
			<h4>MANDA UN MESSAGGIO</h4>
			<form action="<?=$_SERVER['PHP_SELF'];?>" method="POST">
			    <label for="nom">Nome*</label><br>
                <input type="text" id="nom" name="nome" required><br>
				<label for="cgn">Cognome*</label><br>
                <input type="text" id="cgn" name="cognome" required><br>
				<label for="mail">Email*</label><br>
				<input type="email" id="mail" name="email" required><br>
				<label for="num">Telefono*</label><br>
				<input type="tel" id="num" name="telefono" required><br>
                <label for="ogg">Oggetto*</label><br>
				<input type="text" id="ogg" name="oggetto" required><br>
				<label for="mex">Messaggio*</label><br>
				<textarea type="text" id="mex" name="messaggio" rows="6" class="mex" required></textarea><br>
                <input type="submit" name="invio" value="INVIA">
				<?php
				    if(isset($_POST['invio'])){
                        echo "<p>Messaggio inviato! Controlla la tua posta elettronica prossimamente per una risposta.</p>";
						$query_cliente=mysqli_query($conn,"INSERT INTO Clienti(Nome,Cognome,Email,Telefono) VALUES('".$_POST['nome']."','".$_POST['cognome']."','".$_POST['email']."','".$_POST['telefono']."')");
						$query_codice=mysqli_query($conn,"SELECT MAX(Id_cliente) FROM Clienti");
						$num=mysqli_fetch_array($query_codice);
						$orario=date('Y-m-d H:i:s');
						$query_messaggio=mysqli_query($conn,"INSERT INTO Messaggi(Cliente,Impiegato,Orario,Oggetto,Messaggio) VALUES('".$num[0]."',1,'".$orario."','".$_POST['oggetto']."','".$_POST['messaggio']."')");
						
					}
				?>
            </form>			
        </content>
        <footer class="item6">
		    <ul>
			    <?php
				    echo "<li>✉ ".$riga['Email']."</li>";
					echo "<li>✆ ".$riga['Telefono']."</li>";
					echo "<li>".$riga['Paese']." | ".$riga['Città']." ".$riga['CAP']." | ".$riga['Indirizzo']."</li>";
					echo "<h6>".$riga['Nome']." © 2019 | Sito realizzato da Yassir Dahraoui</h6>";
				?>
			</ul>
		</footer>
    </div>
</body>
</html>