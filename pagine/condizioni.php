<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Yass Rent - Noleggia la tua auto</title>
	<link rel="stylesheet" type="text/css" href="../stili/stili_condizioni.css">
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
			    echo "</li>";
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
		    <h2>Condizioni di noleggio</h2>
			<h5>Per il noleggio dei veicoli sono necessari:</h5>
			<ul>
			    <li>Età minima: 21 anni</li>
				<li>Patente di guida valida, rilasciata da almeno 12 mesi</li>
				<li>Possesso di una carta di credito; il canone stabilito nel Contratto di noleggio è da corrispondersi anticipatamente al ritiro della vettura</li>
			</ul>
		    <p>Ove richiesto il Cliente dovrà versare al Locatore l’importo del deposito cauzionale secondo le modalità indicate nel Contratto di noleggio.</p>
			<h2>Modalità di pagamento</h2>
			<h5>Pagamenti permessi nel rispetto delle disposizioni previste dalle leggi vigenti:</h5>
			<ul>
			    <li>Carta di credito</li>
				<li>Bancomat</li>
				<li>Bonifico bancario</li>
				<li>Assegno Circolare</li>
				<li>Contanti</li>
			</ul>
        </content>
        <div class="item5">
		    <a href="https://www.tomtom.com/it_it/"><img src="../immagini/banners/tomtom_banner.jpg"></a>
		</div>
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