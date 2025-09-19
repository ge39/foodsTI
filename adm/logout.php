<?php
session_start();
	if(isset($_SESSION['usuario'])){
		unset($_SESSION["usuario"]); 
		// unset($_SESSION['email']);
		header('location: ./login.php');
	}
	else{
		echo '<a href="./login.php">Logar</a>';
	}
?>