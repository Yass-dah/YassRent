<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Yass Rent - Noleggia la tua auto</title>
	<link rel="stylesheet" type="text/css" href="../stili/stili_inserimento.css">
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
				
				if(isset($_GET['user']))
					$user=$_GET['user'];
				else
					$user=$_POST['user'];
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
			    echo "<h2>Inserisci Impiegato</h2><hr>";
				echo "<form method='POST' action='".$_SERVER['PHP_SELF']."'>";
				echo "Inserisci Nome: <input type='text' name='nome' required><br>"; 
				echo "Inserisci Cognome: <input type='text' name='cognome' required><br>";
				echo "Inserisci Paese: <input type='text' name='paese' required><br>";
			    echo "Inserisci Città: <input type='text' name='città' required><br>";
				echo "Inserisci Indirizzo: <input type='text' name='indirizzo' required><br>";
				echo "Inserisci Data_nascita: <input type='date' name='d_nascita' required><br>";
				echo "Inserisci Username: <input type='text' name='username' required><br>";
				echo "Inserisci Password: <input type='text' name='pass' required><br>";
				echo "Inserisci Telefono: <input type='tel' name='telefono' required><br>";
				echo "Inserisci Sede: <input type='number' name='sede' required><br>";
				echo "<input type='hidden' name='user' value='$user'>";					
				echo "<input type='hidden' name='tabella' value='impiegati'>";
				echo "<input type='submit' name='sub' value='INSERISCI IMPIEGATO'>";
				echo "</form>";
		
				if(isset($_POST['sub'])){
					mysqli_query($conn,"INSERT INTO Impiegati(Nome,Cognome,Paese,Città,Indirizzo,Data_nascita,Username,Password,Telefono,Sede) VALUES('".$_POST['nome']."','".$_POST['cognome']."','".$_POST['paese']."','".$_POST['città']."','".$_POST['indirizzo']."','".$_POST['d_nascita']."','".$_POST['username']."','".$_POST['pass']."','".$_POST['telefono']."','".$_POST['sede']."')");
				    header('Location: visualizza.php?tabella=impiegati&user='.$user);
				}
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