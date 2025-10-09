<?php session_start();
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
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="initial-scale=1.0, user-scalable=no">
  <link rel="stylesheet" type="text/css" href="../css/style.css">
  <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
  <title>Menu com Submenu</title>
 
  <style>
    /* --- Ajustes básicos de navegação --- */
    nav {
      background-color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 30px;
      height: 60px;
      font-family: 'Poppins', sans-serif;
    }

    .nav-links {
      list-style: none;
      display: flex;
      gap: 20px;
      margin: 0;
      padding: 0;
    }

    .nav-links li {
      position: relative;
    }

    .nav-links a {
      color: #008B8B;
      text-decoration: none;
      padding: 8px 12px;
      display: block;
    }

    .nav-links a:hover {
      background-color: #99979bff;
      border-radius: 4px;
    }

    /* --- Submenu --- */
    .submenu {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      background-color: #99979bff;
      list-style: none;
      padding: 5px 0;
      min-width: 180px;
      z-index: 1000;
      border-radius: 4px;
    }

    .submenu li a {
      padding: 8px 15px;
      color: #fff;
    }

    .submenu li a:hover {
      background-color: #555;
    }

    /* Mostrar submenu ao passar o mouse */
    .nav-links li:hover .submenu {
      display: block;
    }

    /* --- Ícone hamburguer --- */
    .burguer {
      display: none;
      cursor: pointer;
      flex-direction: column;
      gap: 4px;
    }

    .burguer div {
      width: 25px;
      height: 3px;
      background: #fff;
    }
    
    /* Responsivo */
    @media (max-width: 768px) {
      .burguer { display: flex; }
      .nav-links {
        display: none;
        position: absolute;
        flex-direction: column;
        top: 60px;
        right: 0;
        background-color: #222;
        width: 100%;
      }

      .nav-links.active {
        display: flex;
      }

      .submenu {
        position: static;
      }
    }
    
  </style>

  <style>
.sessao{
        /*color: rgb(0, 51, 0);/*cor do logo*/
        color:dodgerBlue;
        text-transform: lowercase;
        letter-spacing: 1px;
        font-size: 14px;
        list-style: none;
        margin-left: 0px;
        text-align: center;
        }
@media screen and (min-width: 1024px){
       .sessao{
	/*color: rgb(0, 51, 0);/*cor do logo*/
	text-align: right;
	margin-right: 10px;
        }     
       
}
</style>
 <script src="../js/app.js"></script>
  <script src="../js/busca.js"></script>
</head>
<div class="sessao">
     <?php
      echo 'login :'. subStr(ucfirst($_SESSION['usuario']),0 , 20);
    ?>
          <a href="../adm/logout.php"> Sair</a>
  </div>
<body>

  <nav>
    <div class="burguer" id="burguer">
      <div class="line1"></div>
      <div class="line2"></div>
      <div class="line3"></div>
    </div>

    <ul class="nav-links" id="navLinks">
      <li><a href="../public/index.php">Início</a></li>
      <li>
        <a href="#">Chamado▾</a>
        <ul class="submenu">
          <li><a href="../public/abertura.php?id=1">Novo</a></li>
          <li><a href="../public/encerrado.php">Fechado</a></li>
        </ul>
      </li>

      <li>
        <a href="#">Cadastro▾</a>
        <ul class="submenu">
          <li><a href="../adm/cliente.php?cad=cliente">Cliente</a></li>
          <li><a href="../adm/funcionario.php?cad=Funcionarios">Funcionarios</a></li>
          <li><a href="../adm/produto.php?cad=Produto">Produto</a></li>
        </ul>
      </li>

      <li>
        <a href="#">Relatório▾</a>
        <ul class="submenu">
          <li><a href="../template/adm_relatorio.php">Geral</a></li>
          <li><a href="../template/adm_relatorio_financeiro.php">Financeiro</a></li>
        </ul>
      </li>

      <li><a href="../grafico/grafico_clientes.php">Gráfico</a></li>
      <li><a href="../adm/conhecimento.php?code=1&material=0#">Base</a></li>
    </ul>

    <div class="logo">
      <!-- <h5>IpanemaFoods: Tecnologia</h5> -->
    </div>
  </nav>

  <script>
    // Script para menu mobile
    const burguer = document.getElementById('burguer');
    const navLinks = document.getElementById('navLinks');
    burguer.addEventListener('click', () => {
      navLinks.classList.toggle('active');
    });
  </script>

</body>
</html>
