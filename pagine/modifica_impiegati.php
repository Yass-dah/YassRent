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
				$query=mysqli_query($conn,"SELECT * FROM Impiegati WHERE Id_impiegato='$id'");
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
			    echo "<h2>Modifica Impiegato $id</h2><hr>";
				echo "<form method='POST' action='".$_SERVER['PHP_SELF']."'>";
				while($row=mysqli_fetch_array($query,MYSQLI_ASSOC)){
					echo "Modifica Nome: <input type='text' name='nome' value='".$row['Nome']."' required><br>";
				    echo "Modifica Cognome: <input type='text' name='cognome' value='".$row['Cognome']."' required><br>";
					echo "Modifica Paese: <input type='text' name='paese' value='".$row['Paese']."' required><br>";
					echo "Modifica Città: <input type='text' name='città' value='".$row['Città']."' required><br>";
					echo "Modifica Indirizzo: <input type='text' name='indirizzo' value='".$row['Indirizzo']."' required><br>";
					echo "Modifica Data_nascita: <input type='date' name='d_nascita' value='".$row['Data_nascita']."' required><br>";
					echo "Modifica Username: <input type='text' name='username' value='".$row['Username']."' required><br>";
					echo "Modifica Password: <input type='text' name='pass' value='".$row['Password']."' required><br>";
					echo "Modifica Telefono: <input type='tel' name='telefono' value='".$row['Telefono']."' required><br>";
					echo "Modifica Sede: <input type='number' name='sede' value='".$row['Sede']."' required><br>";
					echo "<input type='hidden' name='user' value='$user'>";
					echo "<input type='hidden' name='id' value='$id'>";
					echo "<input type='hidden' name='tabella' value='impiegati'>";
					echo "<input type='submit' name='sub' value='MODIFICA IMPIEGATO'>";
				}
				echo "</form>";

				if(isset($_POST['sub'])){
					mysqli_query($conn,"UPDATE Impiegati SET Nome='".$_POST['nome']."',Cognome='".$_POST['cognome']."',Paese='".$_POST['paese']."',Città='".$_POST['città']."',Indirizzo='".$_POST['indirizzo']."',Data_nascita='".$_POST['d_nascita']."',Username='".$_POST['username']."',Password='".$_POST['pass']."',Telefono='".$_POST['telefono']."',Sede='".$_POST['sede']."' WHERE Id_impiegato='$id'");
				    header('Location: visualizza.php?tabella=impiegati&user='.$user.'&id='.$id);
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