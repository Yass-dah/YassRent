<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Yass Rent - Noleggia la tua auto</title>
	<link rel="stylesheet" type="text/css" href="../stili/stili_modifica.css">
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
				
				if(isset($_GET['id'],$_GET['user'])){
					$id=$_GET['id'];
					$user=$_GET['user'];
				}
				else{
					$id=$_POST['id'];
					$user=$_POST['user'];
				}
				$query=mysqli_query($conn,"SELECT * FROM Auto WHERE Targa='$id'");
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
			    echo "<h2>Modifica Auto $id</h2><hr>";
				echo "<form method='POST' action='".$_SERVER['PHP_SELF']."'>";
				while($row=mysqli_fetch_array($query,MYSQLI_ASSOC)){
					echo "Modifica Marca: <input type='text' name='marca' maxlength='8' value='".$row['Marca']."' required><br>";
				    echo "Modifica Modello: <input type='text' name='modello' value='".$row['Modello']."' required><br>";
					echo "Modifica Cavalli: <input type='number' name='cavalli' value='".$row['Cavalli']."' required><br>";
					echo "Modifica Categoria: <input type='text' name='cat' value='".$row['Categoria']."' required><br>";
					echo "Modifica Alimentazione: <input type='text' name='alimentazione' value='".$row['Alimentazione']."' required><br>";
					echo "Modifica Anno: <input type='number' min='1900' max='2022' name='anno' value='".$row['Anno']."' required><br>";
					echo "Modifica Km: <input type='number' name='km' value='".$row['Km']."' required><br>";
					echo "Modifica Prezzo: <input type='number' name='prezzo' value='".$row['Prezzo']."' required><br>";
					echo "Modifica Prezzo_noleggio: <input type='number' name='pr_noleggio' value='".$row['Prezzo_noleggio']."' required><br>";
					echo "Modifica Descrizione: <input type='text' name='desc' value='".$row['Descrizione']."' required><br>";
					echo "<input type='hidden' name='user' value='$user'>";
					echo "<input type='hidden' name='id' value='$id'>";
					echo "<input type='hidden' name='tabella' value='auto'>";
					echo "<input type='submit' name='sub' value='MODIFICA AUTO'>";
				}
				echo "</form>";

				if(isset($_POST['sub'])){
					mysqli_query($conn,"UPDATE Auto SET Marca='".$_POST['marca']."',Modello='".$_POST['modello']."',Cavalli='".$_POST['cavalli']."',Categoria='".$_POST['cat']."',Alimentazione='".$_POST['alimentazione']."',Anno='".$_POST['anno']."',Km='".$_POST['km']."',Prezzo='".$_POST['prezzo']."',Prezzo_noleggio='".$_POST['pr_noleggio']."',Descrizione='".$_POST['desc']."' WHERE Targa='$id'");
				    header('Location: visualizza.php?tabella=auto&user='.$user.'&id='.$id);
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