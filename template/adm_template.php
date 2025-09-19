<?php  
    session_start();
    if(!isset($_SESSION['usuario'])){ 
   	header('location: ../adm/login.php ');
	}

    if (empty($_SESSION)) session_start();
        
    if (empty($_SESSION['lastAccess'])) $_SESSION['lastAccess'] = time();
    else {
        $_SESSION['lastAccess'] -= time();
    }

    if ($_SESSION['lastAccess'] > time()+5) {
        session_destroy();
        echo('session timeout');
    }
   if(empty($_SESSION['usuario'])){
    header('location: ../adm/login.php ');
   }
   
?>
	<meta name="viewport" content="initial-scale=1.0, user-scalable=no">
	<link rel="stylesheet" type="text/css" href="../css/style.css">
	<link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">

<nav>
	<div class="burguer">
		<div class="line1"></div>
		<div class="line2"></div>
		<div class="line3"></div>
	</div>
	<ul class="nav-links">
		<li>
			<a href="../adm/cliente.php?cad=cliente">Cliente</a>
		</li>
		<li>
        	<a href="../adm/funcionario.php?cad=Funcionarios">Tecnico</a>
        </li>
        <!--<li>
        	--<a href="../adm/fornecedor.php?cad=Fornecedor">Fornecedor</a>
        </li>-->
        <li>
			<a href="../adm/produto.php?cad=Produto">Produto</a>
		</li>
		
        <li>
			<a href="../public/index.php" target="_self">Voltar</a>
		</li>
	</ul>
	<div class="logo">
		<!--<h5>IpanemaFoods: Tecnologia </h5>-->
		
	</div>
</nav>
<div class="sessao">
	<?php
	   	echo 'login :'.substr($_SESSION['usuario'],0 ,-20);
	?>
 	<a href=".././adm/logout.php"> Sair</a>

</div>
<script src="../js/app.js"></script>
<script src="../js/busca.js"></script>
<style>
	.burguer{
		display: block;
		margin: -150px;	
	}
</style>

