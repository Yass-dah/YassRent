<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Yass Rent - Noleggia la tua auto</title>
	<link rel="stylesheet" type="text/css" href="../stili/stili_prezzo_auto.css">
	<script>
	    function controllo(){
			var d1 = document.getElementById('di');
            var d2 = document.getElementById('df');

            var data1 = d1.valueAsDate;
            var data2 = d2.valueAsDate;
			if(data1>=data2){
				alert("Si è pregati di inserire un giorno per la data di consegna che sia diverso e non precedente a quello della data di ritiro!");
			}
		}
	</script>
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
				if(isset($_GET['targa'])){
					$targa=$_GET['targa'];
					$query=mysqli_query($conn,"SELECT * FROM Auto WHERE Targa='$targa'");
				}
			
				
				while($row=mysqli_fetch_array($query,MYSQLI_ASSOC))
				{
					$marca=$row['Marca'];
					$modello=$row['Modello'];
					$cavalli=$row['Cavalli'];
					$alimentazione=$row['Alimentazione'];
					$anno=$row['Anno'];
					$prezzo=$row['Prezzo_noleggio'];
					$desc=$row['Descrizione'];
				}
				echo "<h2>Noleggia $marca $modello</h2><hr>";
			    echo "<div>";
			    echo "<img src='../immagini/auto/$targa.jpg'>";
			    echo "<form method='POST' action='calcolo_prezzo.php' onsubmit='controllo()'>";
			    echo "<label for='di'>Seleziona giorno data di ritiro*</label><br>";
			    echo "<input type='date' id='di' name='data_inizio' required><br>";
				echo "<label for='df'>Seleziona giorno data di consegna*</label><br>";
				echo "<input type='date' id='df' name='data_fine' required><br>";
				$prezzo2=intval($prezzo*92/100);
				$prezzo3=intval($prezzo*85/100);
				echo "<input type='hidden' name='targa' value='$targa'>";
				echo "<input type='submit' name='invio' value='CALCOLA PREZZO'>";
				echo "<ul><li>1-3 giorni: $prezzo €</li><hr><li>4-7 giorni: $prezzo2 €</li><hr><li>+8 giorni: $prezzo3 €</li><br><li>Prezzo giornaliero (IVA inclusa)</li></ul>";
				echo "</form>";
				echo "<p>$desc</p><hr>";
				echo "<p style='text-decoration:underline;font-size:20px'>$marca $modello</p><hr>";
				echo "<p>- Cavalli: $cavalli </p><hr>";
				echo "<p>- Alimentazione: $alimentazione </p><hr>";
				echo "<p>- Anno: $anno </p>";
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