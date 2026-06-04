<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Yass Rent - Noleggia la tua auto</title>
	<link rel="stylesheet" type="text/css" href="../stili/stili_resoconto.css">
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
        <div class="item3">
		    <a href="https://www.michelin.it/"><img src="../immagini/banners/michelin_banner.jpg"></a>
		</div>  
        <content class="item4">
			<?php
				if(isset($_POST['targa'])){
					$targa=$_POST['targa'];
					$query=mysqli_query($conn,"SELECT * FROM Auto WHERE Targa='$targa'");
				}
			
				while($row=mysqli_fetch_array($query,MYSQLI_ASSOC))
				{
					$marca=$row['Marca'];
					$modello=$row['Modello'];
				}
				
				$nome=$_POST['nome'];
				$cognome=$_POST['cognome'];
				$licenza=$_POST['patente'];
				$telefono=$_POST['telefono'];
				$email=$_POST['mail'];
				$data_nascita=$_POST['data_nascita'];
				$paese=$_POST['paese'];
				$città=$_POST['città'];
				$indirizzo=$_POST['indirizzo'];
				$data_ritiro=$_POST['data_inizio'];
				$data_consegna=$_POST['data_fine'];
				$giorni=$_POST['giorni'];
				$totale=$_POST['totale'];
			    $bool=false;
				
				$sql=mysqli_query($conn,"SELECT Nome,Cognome,Telefono,Email FROM Clienti");
				while($row=mysqli_fetch_array($sql,MYSQLI_NUM)){
					if($row[0]==$nome && $row[1]==$cognome && $row[2]==$telefono && $row[3]==$email)
						$bool=true;
		        }
			    
				if($bool==true)
					mysqli_query($conn,"UPDATE Clienti SET N_patente='$licenza',Data_nascita='$data_nascita',Paese='$paese',Città='$città',Indirizzo='$indirizzo' WHERE Nome='$nome' AND Cognome='$cognome' AND Telefono='$telefono' AND Email='$email'");
			    else
					mysqli_query($conn,"INSERT INTO Clienti(Nome,Cognome,N_patente,Data_nascita,Telefono,Email,Paese,Città,Indirizzo) VALUES('$nome','$cognome','$licenza','$data_nascita','$telefono','$email','$paese','$città','$indirizzo')");
				
				echo "<h2>Noleggio $marca $modello completato</h2><hr>";
			    echo "<div>";
			    echo "<ul>";
				echo "<li>Nome: <strong>$nome</strong></li>";
				echo "<li>Cognome: <strong>$cognome</strong></li>";
				echo "<li>N° patente: <strong>$licenza</strong></li>";
				echo "<li>Telefono: <strong>$telefono</strong></li>";
				echo "<li>Email: <strong>$email</strong></li>";
				echo "<li>Nato il: <strong>$data_nascita</strong></li>";
				echo "<li>Residente in: <strong>$indirizzo, $città, $paese</strong></li>";
				echo "</ul>";
			    echo "<table>";
				echo "<tr><th colspan='5'>NOLEGGIO</th>";
				echo "<tr><th>Auto</th><th>Da</th><th>A</th><th>Giorni</th><th>Totale</th></tr>";
				echo "<tr><td>$marca $modello</td><td>$data_ritiro</td><td>$data_consegna</td><td>$giorni</td><td>$totale €</td></tr>";
				echo "</table><hr>"; 
				echo "<p>La aspettiamo presso la nostra sede in ".$riga['Indirizzo']." a ".$riga['Città']." il giorno $data_ritiro per il pagamento e per ritirare e godersi la sua vettura!";
			    echo "</div>";
				
				$query2=mysqli_query($conn,"SELECT Id_cliente FROM Clienti WHERE Nome='$nome' AND Cognome='$cognome' AND Telefono='$telefono' AND Email='$email'");
				$row=mysqli_fetch_array($query2);
				$id=$row[0];
				
				$query3=mysqli_query($conn,"SELECT Noleggi.Impiegato FROM Noleggi WHERE Noleggi.Id_noleggio=(SELECT MAX(Noleggi.Id_noleggio) AS massimo FROM Noleggi)");
				$row=mysqli_fetch_array($query3);
				$imp=$row[0];
				
				$query4=mysqli_query($conn,"SELECT COUNT(Id_impiegato) AS quantità FROM Impiegati");
				$row=mysqli_fetch_array($query4);
				$qnt=$row[0];
				if($imp==$qnt)
					$imp=1;
				else
					$imp++;
				
				$data=date('Y-m-d');
				mysqli_query($conn,"INSERT INTO Noleggi(Data_inizio,Data_fine,Giorni,Prezzo_totale,Data_prenotazione,Cliente,Auto,Impiegato) VALUES('$data_ritiro','$data_consegna','$giorni','$totale','$data','$id','$targa','$imp')");
			?>
        </content>
        <div class="item5">
		    <a href="https://www.tomtom.com/it_it/"><img src="../immagini/banners/tomtom_banner.jpg"></a>
		</div>
		<aside class="item6">
		    <ul>
			    <li>
			        <a href="auto_noleggio.php?categoria=Compatta">
			            <img width="125" height="85" src="../immagini/categorie/compatte.png" name="compatte">
				        <center>COMPATTE</center>
			        </a>
			    </li>
				<li>
			        <a href="auto_noleggio.php?categoria=Cabrio">
			            <img width="200" height="90" src="../immagini/categorie/cabriolet.png" name="cabrio">
				        <center>CABRIOLET</center>
			        </a>
			    </li>
				<li>
			        <a href="auto_noleggio.php?categoria=Van">
			            <img width="180" height="85" src="../immagini/categorie/van.png" name="van">
				        <center>VAN</center>
			        </a>
			    </li>
				<li>
			        <a href="auto_noleggio.php?categoria=Berlina">
			            <img width="160" height="90" src="../immagini/categorie/berline.png" name="berline">
				        <center>BERLINE</center>
			        </a>
			    </li>
				<li>
			        <a href="auto_noleggio.php?categoria=Sport">
			            <img width="185" height="80" src="../immagini/categorie/sport.png" name="sport">
				        <center>SPORT</center>
			        </a>
			    </li>
				<li>
			        <a href="auto_noleggio.php?categoria=SUV">
			            <img width="170" height="85" src="../immagini/categorie/suv.png" name="suv">
				        <center>SUV</center>
			        </a>
			    </li>
			</ul>
		</aside>
        <footer class="item7">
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