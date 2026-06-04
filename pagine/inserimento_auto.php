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
			    echo "<h2>Inserisci Auto</h2><hr>";
				echo "<form method='POST' action='".$_SERVER['PHP_SELF']."'>";
				echo "Inserisci Targa: <input type='text' maxlength='8' name='targa' required><br>"; 
				echo "Inserisci Marca: <input type='text' name='marca' required><br>";
				echo "Inserisci Modello: <input type='text' name='modello' required><br>";
			    echo "Inserisci Cavalli: <input type='number' name='cavalli' required><br>";
				echo "Inserisci Categoria: <input type='text' name='cat' required><br>";
				echo "Inserisci Alimentazione: <input type='text' name='alimentazione' required><br>";
				echo "Inserisci Anno: <input type='number' min='1900' max='2022' name='anno' required><br>";
				echo "Inserisci Km: <input type='number' name='km' required><br>";
				echo "Inserisci Prezzo: <input type='number' name='prezzo' required><br>";
				echo "Inserisci Prezzo_noleggio: <input type='number' name='pr_noleggio' required><br>";
				echo "Inserisci Descrizione: <input type='text' name='desc' required><br>";
				echo "<input type='hidden' name='user' value='$user'>";					
				echo "<input type='hidden' name='tabella' value='auto'>";
				echo "<input type='submit' name='sub' value='INSERISCI AUTO'>";
				echo "</form>";
		
				if(isset($_POST['sub'])){
					mysqli_query($conn,"INSERT INTO Auto(Targa,Marca,Modello,Cavalli,Categoria,Alimentazione,Anno,Km,Prezzo,Prezzo_noleggio,Descrizione) VALUES('".$_POST['targa']."','".$_POST['marca']."','".$_POST['modello']."','".$_POST['cavalli']."','".$_POST['cat']."','".$_POST['alimentazione']."','".$_POST['anno']."','".$_POST['km']."','".$_POST['prezzo']."','".$_POST['pr_noleggio']."','".$_POST['desc']."')");
				    header('Location: visualizza.php?tabella=auto&user='.$user);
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