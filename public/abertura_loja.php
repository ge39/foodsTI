<?php
	require_once('../persistence/controller_loja.php');
	require_once('../template/chamado_loja.php');
	if(!empty($_SESSION['ultimo_id'] )){
	  $id_img = $_SESSION['ultimo_id'];//adiciona + 1 ao ultimo id do registro de imagens salvas no banco
	}else{
	 $id_img = 62;
	}

?>
<link rel="stylesheet" type="text/css" href="../css/style.css">
<link rel="stylesheet" type="text/css" href="../css/modal-imagem.css">

<div class="titulo"><p>ABERTURA DE CHAMADO</p></div>
		 <?php
	        if(isset($_SESSION['mensagem'])){
	            echo $_SESSION['mensagem'];
	            unset($_SESSION['mensagem']);
	        }
	     ?>
<div class="div_botao"><a href="#abrirModal" data-toggle="abrirModal" data-target="abrirModal">
	<button type="button" class="botao_enviar" onclick="document.getElementsByTagName('abrirModal'); style.display='inline-block'">Adicionar imagem</button></a>
</div>

<!-- inicio modal -->
<div class="modal" id="abrirModal">
	<a href="#fechar" title="Fechar" class="fechar">x</a>
		<div class = "header-modal">
			<h3>Adicionar imagem ao Chamado</h3>
		</div>

		<div class="conteudo">
			<div class="container">
<!-- carrega imagens -->
		
	<div class="div-imagens">
		 <?php
	        if(isset($_SESSION['mensagem'])){
	            echo $_SESSION['mensagem'];
	            unset($_SESSION['mensagem']);
	        }
	     ?>
        <form method="POST" action="../persistence/proc_cad_img.php" enctype="multipart/form-data">
            <div class ="input-imagem" >
            	<input  type="file" name="arquivo" id="imagem" onchange="previewImagem()"><br><br>
            </div>
            <div class = "div-img"><img><br><br>
            </div>
            <div class="btn-cadastrar" >
            	<input class ="btn" name="enviar-formulario" type="submit" value="Inserir imagem">
            </div>
        </form>
	</div>
	<div>
		<script>
			function previewImagem(){
	            var imagem = document.querySelector('input[name=arquivo]').files[0];
	            var preview = document.querySelector('img');
	            
	            var reader = new FileReader();
	            
	            reader.onloadend = function () {
	                preview.src = reader.result;
	            }
	            
	            if(imagem){
	                reader.readAsDataURL(imagem);
	            }else{
	                preview.src = "";
	            }
	        }
		</script>
	</div> 	
</div>

		<div class="footer-modal">
			<p>Footer Modal</p>
		</div>
</div>
</div>
<!-- fimmodal -->

<div class="container">
<!-- fim carrega imagens -->
	<form action="../persistence/crud_loja.php" method="GET">
		<div class="loja">
			<label>loja</label><br>
			<input type="hidden" name="id_imagem" value="<?php echo $id_img ;?>">
			<select class="select" required="required" name="id">
				<option></option>
				<?php foreach ($var_loja as $row) { ?>
				<option value="<?php echo $row['id_loja'];?>"><?php echo $row['loja'];?></option>	
				<?php }?>
			</select>
			<input type="hidden" name="id_tecnico" value="12" readonly="">
		</div>
		
		<div class="solicitante">
			<label>Solicitante</label><br>
			<input class="input" type="text" name="solicitante" placeholder="solicitante" required="">
			<input type="hidden" name="id_priore" value="1">
			<input type="hidden" name="atendimento" value = "2">
		</div>
		
		<div>
			<input class="datachamado" type="hidden" readonly name="data" value="<?php 
				date_default_timezone_set('America/Sao_Paulo');
				$date = date('d-m-Y H:i');
			echo $date;?>">
		</div>
		<div class="solicitacao">
			<label>Solicitação do loja</label><br>
			<input text=""class="input" required = "" name ="defeito_reclamado" placeholder="Descreva as informações passadas pelo usuario" maxlength="76"></textarea>
		</div>
			
		<div>
			<input type="hidden" name="status" value="1">
			<input type="hidden" name="status_chamado" value="4">
			<input type="hidden" name="code" value="0">
		</div>
			
		<div class="botao_fechar">
			<input class="button" type="submit" name=""  value="Gerar Chamado">
		</div>
		<hr>
	</form>
</div>

<!-- <img src="../imagens/2/77625.jpg"> -->
<style>

	.input-imagem{
		width: 100px;
		height: 20px;
		margin: 20px 10px;
		background-color: lightblue;
	}
	.btn-cadastrar{
		width: 500px;
		margin: 10px;
	}
	.btn{
		border-radius: 10px ;
		padding: 5px 20px;
		background-color: dodgerBlue;
		color: white
	}
	img{
		width: 500;
	}
	.div-img{
		width: 400px;
		margin-left: 10px;
		/*float: right;*/

	}
	.div-imagens{
		width: 98%;
		margin-left: 10px ;
		display: inline-block;
		direction: column;
		border: solid 1px gray;
		/*height: 0 auto;*/
		/*float: left;*/
	}
	input[type=file] {
	    float: left;
	    display: block;
	    
	}
	.hide {
	    display: none;
	    float: left;
	}
	.select{
			width: 100%;
	}
	.titulo{
		margin-left:  5px;
		font-weight: bold;
		font-family: Poppins;
		background-color: #00539C;
		color: white;
		text-align: center;
		width: 99%;
		height: 40px;
		padding: 5px 0;
		letter-spacing: 10px;
	}
	.container
	{
		display: inline-block;
		width:98%;
		/*height: 0 auto;*/
		margin: 10px;
		border: solid 1px dodgerBlue;
		padding: 10px;
	}
	.datachamado{
		width: 120px;
	}
	.button{
		padding:5px 15px;
		background: dodgerBlue;
		color: #FFF;
		border-radius: 10px;
	}
	
	.data{
		display: inline-block;
		width:16%;
		/*background-color:#A9F5A9; */
		padding: 10px;
		margin:  3px 4px;
		height:0 auto;
	}
	.loja{
		display: inline-block;
		width:15%;
		/*background-color:#A9F5A9; */
		padding: 10px;
		margin:  3px 4px;
		height:0 auto;
	}
	.tecnico{
		display: inline-block;
		width:20.7%;
		/*background-color: #A9F5A9;*/
		padding: 10px;
		margin: 3px 4px;
		height:0 auto;
	}
	.solicitante{
		display: inline-block;
		width: 28.3%;
		/*background-color:#A9F5A9; */
		padding: 10px;
		margin:3px 4px;
		height:0 auto;
		
	}
	.prioridade{
		display: inline-block;
		width: 15%;
		/*background-color:#A9F5A9;*/
		padding: 10px;
		margin: 3px 4px;
		height:0 auto;
	}
	
	.solicitacao{
		display: inline-block;
		width: 99%;
		/*background-color:#A9F5A9; */
		padding: 10px;
		margin:3px 4px;
		height:0 auto;
	}
	.estoque{
		display: inline-block;
		width: 97%;
		/*background-color:#A9F5A9;*/
		padding: 10px;
		margin:3px 4px;
		height:0 auto;
	}
	.chamado{
		display: inline-block;
		width: 97%;
		/*background-color: #A9F5A9;*/
		padding: 10px;
		margin:3px 4px;
		height:0 auto;
	}
	.input{
		width: 100%;
	}
	
@media screen and (max-width: 1024px){
	.div-img{
		width: 90%;
		margin-left: 5px;
	}
	img{
		width:100%;
	}
	.div-imagens{
		margin: 15px ;
		width: 98%;
		margin: 20px 0;
		display: inline-block;
		direction: column;
	}
	.titulo{
		display: inline-block;
		direction: column;
        justify-content: center;
		font-family: Helvetica;
		text-align: center;
		font-size: 13px;
		width: 98%;
		margin-left:  1%;
		border:solid 0px;
	}
		.container
	{
		display: inline-block;
		margin:0 10px;
		border: solid 0;
		width: 98%;
	}
		.loja{
		display: inline-block;
		width:100%;
		margin-left: -5px;
		height:0 auto;

	}
	.tecnico{
		display: inline-block;
		width: 100%;
		margin-left: -5px;
	}
	.solicitante{
		display: inline-block;
		width: 100%;
		margin-left: -5px;
		
		
	}
	.data{
		width: 100%;
		margin-left: -5px;
	}
	.prioridade{
		display: inline-block;
		width: 100%;
		margin-left: -5px;
		
	}
	.solicitacao{
		display: inline-block;
		width: 100%;
		margin-left: -5px;
		
	}
	.estoque{
		display: inline-block;
		width: 100%;
		margin-left: -5px;
		
	}
	.chamado{
		display: inline-block;
		width: 100%;
		margin-left: -5px;
		padding: 10px;

	}
	.botao_fechar{
		display: inline-block;
		width:100%;
		margin-left: -5px;
	}
}
	
</style>