<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login area riservata</title>
	<link rel="stylesheet" type="text/css" href="../stili/stili_login.css">
	<script type="text/javascript">
	    function mostrapass() {
            var x = document.getElementById('ps');
            if (x.type == "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
	</script>
</head>
<body>
    <a href="../index.php">
	    <img src="../immagini/loghi/logo_azienda.png">
	</a>
    <form action="<?=$_SERVER['PHP_SELF'];?>" method="POST">
        <h2> Login </h2>
        <input type="text" name="user" placeholder="username">
        <input type="password" name="pwd" id="ps" placeholder="password">
        <a onclick="mostrapass()">👀</a>
        <input type="submit" name="invio" value="ACCEDI">
	<?php
	    include "connessione.php";
		
	    if(isset($_POST['invio'])){
            $user = $_POST['user']; 
            $password = $_POST['pwd'];
			$query=mysqli_query($conn,"SELECT Username,Password FROM Impiegati");
			
			$bool=false;
			while($riga=mysqli_fetch_array($query)){
				if($user==$riga['Username'] && $password==$riga['Password'])
				    $bool=true;
			}
			if($bool==true)
				header('Location: area_riservata.php?user='.$user);
			else
				echo "<p>Password e/o username errata,<br>*Solo gli addetti possono accedere<br> In caso di errori o dimenticanze contattare la sede per eventuali credenziali</p>";
        }  
	?>
</form>
</body>
</html>