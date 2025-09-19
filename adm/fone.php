<?php
	require_once('../template/loja_main_template.php');
	require_once('../persistence/loja.php');
	require_once('../persistence/loja_select.php');
	
	
?>
<link rel="stylesheet" type="text/css" href="../css/style.css">
<link rel="stylesheet" type="text/css" href="../css/loja.css">
<!-- <link rel="stylesheet" type="text/css" href="../css/loja_modal.css"> -->
<script src="../js/app.js"></script>
<script src="../js/busca.js"></script>

<!-- <div class="titulo">
	<p>Telefone das Lojas</p>
</div> -->

<div class="container">

	<!--Modal-->
	<div class="modal" id="abrirModal">
		<a href="#fechar" title="fechar" class="fechar"></a>
		<div class="header-modal">
				<div class="titulo1"><p>TELEFONE DAS LOJAS</p></div>
		</div>
		<div class="conteudo-modal">

			<?php foreach($var_loja as $loja) { ?>
				<div class="div-loja"><?php echo $loja['loja'];?></div>
				<div class="div-nome"><?php echo $loja['nome'];?></div>
				<div class="div-cnpj"><?php echo $loja['cnpj'];?></div>
				<div class="div-tel"><?php echo $loja['telefone'];?></div>
				<div class="div-end"><?php echo $loja['endereco'];?></div>
				<div class="div-cep"><?php echo $loja['cep'];?></div>
				<!-- <a href="../adm/loja_edit.php?id=<?php echo $loja['id'];?>&code=1"><button class="btn-editar">Editar</button></a> -->
				<hr style="margin-top: 3px;">
			<?php }?>

		</div>
		<div class="footer-modal">
			
		</div>
		
	</div>
	<!-- fim modal -->
</div>
<style>
	.titulo1{
		font-family: Poppins,Helvetia, verdana, arial;
		letter-spacing: 5px;
		margin:0 0.5%;
		font-weight: bold;
		color:white;
		/*background-color: #2E8B57;*/
		text-align: center;
		width: 99%;
		display: inline-block;
		direction: column;
		/*height: 50px;*/
		/*padding:10px 2px;*/
	}
	.p{
		width: 100%;
		/*padding: 10px;*/
		font-family: Poppins,Helvetia, verdana, arial;
		letter-spacing: 2%;
		font-size: 110%;

	}
	.div-loja{display: inline-block;direction: column;width: 100%;}
	.div-nome{display: inline-block;direction: column;width: 80%;}
	.div-cnpj{display: inline-block;direction: column;width: 100%;}
	.div-tel{display: inline-block;direction: column;width: 100%;}
	.div-end{display: inline-block;direction: column;width: 100%;}
	.div-cep{display: inline-block;direction: column;width: 100%}
	
	.div-select{
		width: 100%;
		font-size: 18px;
		font-weight: bold;
	}
	.modal {
	  position: fixed;
	  top: 0;
	  right: 0;
	  bottom: 0;
	  left: 0;
	  width: 99%;
	  height: 550px;
	  margin: 15% 1px;
	  border:solid lightgray 1px;
	  font-family: Arial, Helvetica, sans-serif;
	  background: seashell;/*rgba(0,0,0,0.8);*/
	  z-index: 2;
	  opacity:0;
	  -webkit-transition: opacity 400ms ease-in;
	  -moz-transition: opacity 400ms ease-in;
	  transition: opacity 400ms ease-in;
	  pointer-events: none;
	}
	.conteudo-modal{
		display: inline-block;
		direction: column;
		padding: 0 10px;
		width: 99%;
		height: 90%;
		font-size: 12px;
		font-weight: normal;
		overflow-y: scroll; 
		max-height:85%;
	}
	input[type=text] {
		width: 100%;
		font-size: 16px;
		font-family: poppins;	
	}

	.container{
		display: inline-block;
		direction: column;
		width: 99%;
		background-color:white;
		padding: 10px;
		margin:  5px;
		font-size: 18px;
		font-family: poppins;	
		color:#001a00;
		font-weight: bold;
	}
	.botao_salvar{
		padding: 10px 0;
		color: white;
	}
	.btn-listar{
		display: inline-block;
		direction: column;
		background-color:none;
		width: 100%;
	}
	.btn-editar{
		width: 20%;
		background-color: #008B8B;
		border-radius: 8px;
		height: 30px;
		color: lightgray;
		margin-left: 5px;
	}
	.botao_enviar{
		display: inline-block;
		direction: column;
		width: 200px;
		font-size: 18px;
		padding: 10px;
	}
	.button{
		width: 100%;
		height: 40px;
		font-family: poppins;
		font-size: 20px;
		background-color: #008B8B;
		border-radius: 8px;
		color: white;
	}
@media screen and (min-width: 1250px){
	.div-loja{display: inline-block;direction: column;width: 20px;}
	.div-nome{display: inline-block;direction: column;width: 350px;}
	.div-cnpj{display: inline-block;direction: column;width: 120px;}
	.div-tel{display: inline-block;direction: column;width: 250px;}
	.div-end{display: inline-block;direction: column;width: 370px;}
	.div-cep{display: inline-block;direction: column;width: 70px;}
	.titulo{
		width: 99%;
		margin: 0 5px;
		padding: 2px 10px;
		letter-spacing: 10px;
		font-size: 130%;
	}
	.button{
		width: 10%;
		height: 40px;
		background-color: #008B8B;
		color: white
	}
	.btn-editar{
		width: 70px;
		background-color: #008B8B;
		padding: 0 ;
		height: 30px;
		margin: 2px;
		/*border-radius: 8px;*/
	}
	.modal{
		margin: 100px 5px;
	}
	.conteudo-modal{
		display: inline-block;
		direction: column;
		padding: 10px;
		width: 99%;
		height: 90%;
		font-size: 12px;
		font-weight: normal;
		overflow-y: scroll; 
		max-height:85%;
	}
	.btn-listar{
		display: inline-block;
		direction: column;
		background-color: none;
		margin: -60px 300px;
		height: 52px;
		
	}
	.botao_enviar{
		display: inline-block;
		direction: column;
		width: 200px;
		font-size: 18px;
		padding: 10px;
	}
}
 
</style>