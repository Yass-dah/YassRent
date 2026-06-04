<?php
    include 'connessione.php';
	
	$user=$_GET['user'];
	$id=$_GET['id'];
	$tabella=$_GET['tabella'];
	
	switch($tabella){
		case 'sedi':
		    mysqli_query($conn,"DELETE FROM $tabella WHERE Id_sede='$id'");
			break;
		case 'auto':
		    mysqli_query($conn,"DELETE FROM $tabella WHERE Targa='$id'");
			break;
	    case 'impiegati':
		    mysqli_query($conn,"DELETE FROM $tabella WHERE Id_impiegato='$id'");
			break;
        case 'clienti':
		    mysqli_query($conn,"DELETE FROM $tabella WHERE Id_cliente='$id'");
			break;
		case 'messaggi':
		    mysqli_query($conn,"DELETE FROM $tabella WHERE Orario='$id'");
			break;
		case 'noleggi':
		    mysqli_query($conn,"DELETE FROM $tabella WHERE Id_noleggio='$id'");
			break;
	}
	
	header('Location: visualizza.php?user='.$user.'&tabella='.$tabella);
?>