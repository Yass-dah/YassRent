<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Yass Rent - Noleggia la tua auto</title>
	<link rel="stylesheet" type="text/css" href="../stili/stili_visualizza.css">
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
				$tabella=$_GET['tabella'];
				if($tabella!="messaggi")
				    $query=mysqli_query($conn,"SELECT * FROM $tabella");
				else
					$query=mysqli_query($conn,"SELECT Messaggi.Orario,Clienti.Email,Messaggi.Oggetto,Messaggi.Messaggio FROM $tabella INNER JOIN Clienti ON $tabella.Cliente=Clienti.Id_cliente");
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
			    echo "<h2>$tabella</h2>";
				
				if($tabella!="messaggi" && $tabella!="noleggi")
				    echo "<hr><button onclick=location.href='inserimento_$tabella.php?tabella=$tabella&user=$user'>+ AGGIUNGI $tabella</button><hr>";
		
			    echo "<table><tr><th></th>";
				$col=0;
				while($campo=mysqli_fetch_field($query)){   
				    echo "<th>".$campo->name."</th>";
					$col++;
				}
				echo "</tr>";
				
				while($row=mysqli_fetch_array($query)){
					echo "<tr><td>";
					if($tabella!="messaggi" && $tabella!="noleggi"){
			            echo "<button onclick=location.href='modifica_$tabella.php?id=".$row[0]."&tabella=".$tabella."&user=".$user."'>MODIFICA</button>";
					}
			        echo "<button onclick=location.href='eliminazione.php?id=".$row[0]."&tabella=".$tabella."&user=".$user."'>ELIMINA</button></td>";
			        for($i=0;$i<$col;$i++)
						echo "<td>$row[$i]</td>";
					echo "</tr>";
                }
			    echo "</table>";
				if($tabella=="messaggi")
			        echo "<button style='margin-left:80px' onclick=location.href='https://mail.google.com/mail/u/0/'>RISPONDI SU GMAIL</button>";
				else if($tabella=="noleggi")
                    echo "<button style='margin-left:80px' onclick=location.href='../index.php'>+ AGGIUNGI NOLEGGIO</button>";		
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