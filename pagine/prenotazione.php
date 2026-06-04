<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Yass Rent - Noleggia la tua auto</title>
	<link rel="stylesheet" type="text/css" href="../stili/stili_prenotazione.css">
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
				$data_ritiro=$_POST['data_inizio'];
				$data_consegna=$_POST['data_fine'];
				$giorni=$_POST['giorni'];
				$totale=$_POST['totale'];
			
				echo "<h2>Noleggia $marca $modello</h2><hr>";
			    echo "<div>";
			    echo "<img src='../immagini/auto/$targa.jpg'>";
			    echo "<ul>";
				echo "<li>Da: <strong>$data_ritiro</strong></li><hr><li>A:<strong> $data_consegna</strong></li><hr><li>Giorni: <strong>$giorni</strong></li><hr>";
				echo "<li style='background-color:black;font-size:20px;padding:5px;border-radius:5px;font-weight:bold;color:white'>Totale: $totale €</li>";
				echo "<li>(IVA inclusa)</li>";
				echo "</ul>";
				echo "<h3>Completa la tua prenotazione</h3>";
				echo "<form method='POST' action='resoconto.php'>";
				echo "<input type='text' name='nome' placeholder='Nome' required>";
				echo "<input type='text' name='cognome' placeholder='Cognome' required>";
				echo "<input type='text' name='patente' placeholder='N° patente' required><br>";
				echo "<label for='nascita'>Data di nascita*</label>";
				echo "<input type='date' name='data_nascita' max='1999-06-01' id='nascita'>";
                echo "<input type='tel' name='telefono' placeholder='Telefono'>";
                echo "<input type='email' name='mail' placeholder='Email'>";	
                echo "<input type='text' name='paese' placeholder='Paese di residenza'>";
                echo "<input type='text' name='città' placeholder='Città'>";
                echo "<input type='text' name='indirizzo' placeholder='Indirizzo'>";
                echo "<input type='hidden' name='data_inizio' value='$data_ritiro'>";
				echo "<input type='hidden' name='data_fine' value='$data_consegna'>";
				echo "<input type='hidden' name='giorni' value='$giorni'>";
				echo "<input type='hidden' name='targa' value='$targa'>";
				echo "<input type='hidden' name='totale' value='$totale'>";
				echo "<input type='submit' value='PRENOTA'>";
				echo "</form>";
			    echo "</div>";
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