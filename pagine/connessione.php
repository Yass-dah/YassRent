<?php
    $nome_serv="localhost";
	$database="database_noleggio";
	$user="root";
	$password="";
	
	$conn=mysqli_connect($nome_serv,$user,$password,$database);
    if(!$conn) 
		die('Non riesco a connettermi: '.mysqli_error());
?>