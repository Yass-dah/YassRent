<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Yass Rent - Noleggia la tua auto</title>
	<link rel="stylesheet" type="text/css" href="stili.css">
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
	    include 'pagine/connessione.php';
		
		$query=mysqli_query($conn,"SELECT * FROM sedi WHERE Id_sede=1");
		
	?>
    <div class="grid-container">
        <header class="item1">
            <img src="immagini/loghi/logo_azienda.png" style="float:left">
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
                <li><button onclick="location.href='index.php'">HOME</button></li>
                <li><button onclick="location.href='pagine/auto_noleggio.php'">AUTO</button></li>
                <li><button onclick="location.href='pagine/azienda_noleggio.php'">AZIENDA</button></li>
                <li><button onclick="location.href='pagine/condizioni.php'">CONDIZIONI</button></li>
                <li><button onclick="location.href='pagine/contattaci.php'">CONTATTACI</button></li>
                <li><button class="riservata" onclick="location.href='pagine/login_area_riservata.php'">AREA RISERVATA</button></li>
	        </ul>
        </nav>
        <div class="item3">
		    <a href="https://www.michelin.it/"><img src="immagini/banners/michelin_banner.jpg"></a>
		</div>  
        <content class="item4">
		    <a href="pagine/prezzo_auto.php?targa=ED987KI"><img src="immagini/auto/maserati_home.jpg"></a>
		    <h2>NOLEGGIA LA TUA AUTO</h2><hr>
            <form action="pagine/calcolo_prezzo.php" method="POST" onsubmit="controllo()">
			    <?php
				    $query=mysqli_query($conn,"SELECT Targa,Marca,Modello FROM auto");
				?>
			    <label for="vettura">Seleziona auto *</label><br>
                <select id="vettura" name="targa" required>
				    <?php
					    while($row=mysqli_fetch_array($query))
				            echo "<option value='$row[0]'>$row[1] $row[2]</option>";
					?>
                </select><br>
				<label for="di">Seleziona giorno data di ritiro *</label><br>
				<input id="di" type="date" name="data_inizio" required><br>
				<label for="df">Seleziona giorno data di consegna *</label><br>
				<input id="df" type="date" name="data_fine" required><br>
				<input type="submit" value="CALCOLA PREZZO">
            </form>
        </content>
        <div class="item5">
		    <a href="https://www.tomtom.com/it_it/"><img src="immagini/banners/tomtom_banner.jpg"></a>
		</div>
        <aside class="item6">
		    <ul>
			    <li>
			        <a href="pagine/auto_noleggio.php?categoria=Compatta">
			            <img width="125" height="85" src="immagini/categorie/compatte.png" name="compatte">
				        <center>COMPATTE</center>
			        </a>
			    </li>
				<li>
			        <a href="pagine/auto_noleggio.php?categoria=Cabrio">
			            <img width="200" height="90" src="immagini/categorie/cabriolet.png" name="cabrio">
				        <center>CABRIOLET</center>
			        </a>
			    </li>
				<li>
			        <a href="pagine/auto_noleggio.php?categoria=Van">
			            <img width="180" height="85" src="immagini/categorie/van.png" name="van">
				        <center>VAN</center>
			        </a>
			    </li>
				<li>
			        <a href="pagine/auto_noleggio.php?categoria=Berlina">
			            <img width="160" height="90" src="immagini/categorie/berline.png" name="berline">
				        <center>BERLINE</center>
			        </a>
			    </li>
				<li>
			        <a href="pagine/auto_noleggio.php?categoria=Sport">
			            <img width="185" height="80" src="immagini/categorie/sport.png" name="sport">
				        <center>SPORT</center>
			        </a>
			    </li>
				<li>
			        <a href="pagine/auto_noleggio.php?categoria=SUV">
			            <img width="170" height="85" src="immagini/categorie/suv.png" name="suv">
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