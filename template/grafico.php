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
    <!-- <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css"> -->
    <!-- <script src="../js/app.js"></script> -->
    <!-- <script src="../js/busca.js"></script>   -->
<nav>
	<div class="burguer">
		<div class="line1"></div>
		<div class="line2"></div>
		<div class="line3"></div>
	</div>
	<ul class="nav-links">
        <li>
        	<a href="../grafico/grafico_tecnico.php">Técnico</a>
        </li>
        <li>
          <a href="../grafico/grafico_diario.php">Dias</a>
       </li>
        <li>
		  <a href="../grafico/grafico_clientes.php">clientes</a>
	   </li>
       <li>
          <a href="../grafico/grafico_regiao.php">Regiao</a>
       </li>
       <li>
            <a href="../grafico/grafico_atendimento.php">Atendimento</a>
         </li>
         <li>
            <a href="../grafico/dashboard.php">Dashboard</a>
        </li>
        <li>
            <a href="../public/index.php">Inicio</a>
         </li>
	</ul>
        
	<div class="logo">
		<!--<h5>IpanemaFoods: Tecnologia </h5>-->
	</div>
</nav>
<div class="sessao">
	<?php
         echo 'login :'.ucfirst($_SESSION['usuario']);
     
	 ?>
        <a href="../adm/logout.php"> Sair</a>
</div>

<script type="text/javascript">
    const navSlide = ()=> {
    const burguer = document.querySelector('.burguer');
    const nav = document.querySelector('.nav-links');
    const navLinks = document.querySelectorAll('.nav-links li');

    
    burguer.addEventListener('click',() => {

            //Toggle nav
        nav.classList.toggle('nav-active');
      
        //Animate links
        navLinks.forEach((link,index) => {
            if(link.style.animation) {
                link.style.animation=''
            }else{
                link.Style.Animation = 'navLinkFade 0.5s ease forwards ${index / 7 + 1.5}s';
            }
        });
        //Burguer Animation
        burguer.classList.toggle('toggle');
    });
}

navSlide();

// Get the modal
var modal = document.getElementById('myModal');

// Get the button that opens the modal
var btn = document.getElementById("myBtn");

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks the button, open the modal 
btn.onclick = function() {
  modal.style.display = "block";
}

// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
}

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
</script>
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
         color:dodgerBlue;
	/*color: rgb(0, 51, 0);/*cor do logo*/
	text-align: right;
	margin-right: 10px;
        }     
       
}
</style>



