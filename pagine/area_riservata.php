<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Yass Rent - Noleggia la tua auto</title>
	<link rel="stylesheet" type="text/css" href="../stili/stili_area_riservata.css">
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
			    echo "</ul>";
				
                $user=$_GET['user'];
				
			    $query=mysqli_query($conn,"SELECT * FROM Impiegati WHERE Username='$user'");
				$utente=mysqli_fetch_array($query);
			?>
        </header>
        <nav class="item2">
            <ul class="a">
			    <li style="float:left;padding:17px 0 17px 0;font-size:14px">Utente: <?php echo $user; ?></li>
                <li><button onclick="location.href='visualizza.php?tabella=sedi&user=<?php echo $user; ?>'">SEDI</button></li>
                <li><button onclick="location.href='visualizza.php?tabella=auto&user=<?php echo $user; ?>'">AUTO</button></li>
                <li><button onclick="location.href='visualizza.php?tabella=impiegati&user=<?php echo $user; ?>'">IMPIEGATI</button></li>
                <li><button onclick="location.href='visualizza.php?tabella=clienti&user=<?php echo $user; ?>'">CLIENTI</button></li>
                <li><button onclick="location.href='visualizza.php?tabella=messaggi&user=<?php echo $user; ?>'">MESSAGGI</button></li>
				<li><button onclick="location.href='visualizza.php?tabella=noleggi&user=<?php echo $user; ?>'">NOLEGGI</button></li>
				<li><button onclick="location.href='factoring.php?user=<?php echo $user; ?>'">FACTORING</button></li>
                <li><button class="home" onclick="location.href='../index.php'">LOG-OUT</button></li>
	        </ul>
        </nav>
        
        <content class="item4">
		    <?php
			    echo "<h2>Il tuo profilo</h2>";
			    echo "<table>";
			    echo "<tr><th>Nome</th><th>Cognome</th><th rowspan='4' colspan='2'><img src='../immagini/loghi/user.png' width='250' height='250'></th></tr>";
			    echo "<tr><td>".$utente['Nome']."</td><td>".$utente['Cognome']."</td></tr>";
				echo "<tr><th>Residenza</th><th>Data di nascita</th></tr>";
				echo "<tr><td>".$utente['Indirizzo']." ".$utente['Città']." ".$utente['Paese']."</td><td>".$utente['Data_nascita']."</td></tr>";
				echo "<tr><th colspan='2'>Username</th><th>Password</th><th>Telefono</th></tr>";
				echo "<tr><td colspan='2'>".$utente['Username']."</td><td>".$utente['Password']."<td>".$utente['Telefono']."</td></tr>";
				echo "</table>";
			?>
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