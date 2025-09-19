<?php
	require_once('../template/loja_main_template.php');
        require_once('../persistence/controller.php');
	$id = $_GET['id'];
?>
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css"> -->
<link rel="stylesheet" type="text/css" href="../css/style.css">
<div class="titulo">
	<p>EDITAR  CHAMADOS</p>
</div>

<div class="container">
	
	<form action="../persistence/crud_loja.php" method="get">
		<?php foreach ($var_select as $row) {?>	
			<!-- codigo editar-->
			<input type="hidden" name="code" value="3">
            <div class="id">
				<label>Id</label><br>
				<input class="input" type="text" name="id_chamado" value="<?php echo $row['id'];?>" readonly>
			</div>
			<div class="id">
				<label>Chamado</label><br>
				<input class="input" type="text" name="" readonly value="<?php echo date('d/m/Y H:i', strtotime($row['data_abertura_chamado']));?>" readonly>
			</div>
			<div class="loja">
				<label>loja</label><br>
				<select name="id_loja" required="" >
					<option value = "<?php echo $_SESSION['id_loja'];?>"><?php echo $row['loja'];?></option>
				</select>
			</div>
			<div class="solicitante">
				<label>Solicitante</label><br>
				<input class="input" type="text" name="solicitante" required="" value="<?php echo $row['solicitante'];?>">
			</div>
			
			<input class="datachamado" type="hidden" readonly name="data" value="<?php 
			date_default_timezone_set('America/Sao_Paulo');
			$date = date('d-m-Y H:i');
			echo $date;?>">
		
			<div class="tecnico">
				<label>Técnico</label><br>
				<select name="id_tecnico" required="">
					<option value ="<?php echo $row['id_tecnico'];?>"><?php echo $row['nome'];?></option>
                                                                          
					<!-- <?php foreach ($var_tec as $tecnico) { ?>
					<option value ="<?php echo $tecnico['id'];?>">
						<?php echo $tecnico['nome'];?> 
						<?php } ?>
					</option> -->
				</select>
			</div>
			<div class="prioridade">
				<label>Prioridade</label><br>
				<select name="id_prioridade" required="">
					<option value ="<?php echo $row['id_priori'];?>"><?php echo $row['prioridade'];?></option>
					
					<?php foreach($var_priore as $priore) { ?>
						<option value = "<?php echo $priore['id'];?>"><?php echo $priore['prioridade'];?></option>
					<?php } ?> 
				</select>
				<!-- <input type="text" name="priore"  value="<?php echo $row['prioridade'];?>"> -->
			</div>
			<!-- <div class="prioridade">
				<label>Atendimento</label><br>
				<select name="atendimento" required="">
					<option value="<?php echo $row['id_atendimento'];?>"><?php echo $row['descricao'];?></option>
					<option value="1">Externo</option>
					<option value="2">Interno</option>
				</select>
			</div> -->
			<div class="status_chamado">
				<label>Status Chamado</label><br>
				<select name="status_chamado" required="">
                    <option value="<?php echo $row['id_chamado'];?>"><?php echo $row['descricao_chamado'];?></option>
                   <!--  <option value="1">Atendido</option>
                    <option value="2">Em Atendimento</option>
                    <option value="3">Pendente</option>
                    <option value="6">Aguard-Peça</option>
                    <option value="7">Reaberto</option> -->
				</select>
			</div>
			<!-- <div class="data"> -->
				<!-- <label>Data Atual</label><br> -->
				<input class="input" type="hidden" readonly = "" name="atualizacao" value="<?php 
				date_default_timezone_set('America/Sao_Paulo');
				$date = date('d-m-Y H:i');
				echo $date;?>">
			<!-- </div> -->
			<div class="defeito_reclamado">
				<label>Defeito Reclamado</label><br>
				<textarea class ="input" rows="4" cols="5" maxlenght = "76"name="defeito_reclamado"><?php echo $row['reclamado'];?></textarea>
			</div>
			<div class="avaliacao_tecnico">
				<label>Avaliação Técnica</label><br>
				<input class="input" type="text" name="avaliacao" maxlenght = "100" readonly value="<?php echo $row['avaliacao_tecnico'];?>">
			</div>
			<div class="mensagem">
				<label>Solução Técnica</label><br>
				<textarea class ="input" rows="4" cols="5" maxlength = "7500" readonly name="solucao"><?php echo $row['solucao'];?></textarea>
			</div>
	
			<div class="pendencia">
				<label>Qual a Pendência</label><br>
				<input class="input" type="text" name="pendencia" readonly placeholder="Pendenciacao técnica" maxlength="60" value="<?php echo$row['pendencia'];?>">
			</div>
			<div class="atendimento">
				<label>Atendimento</label><br>
				<select required="" name="atendimento">
					<option value = "<?php echo $row['id_atendimento'];?>"><?php echo $row['descricao'];?></option>
					<!-- <option value="1">Externo</option> -->
					<!-- <option value="2">Remoto</option> -->
				</select>
			</div> 
			<div class="botao_fechar">
				<input class = "button" type="submit" name=""  value="Confirmar">	
			</div>
		<?php }?>
	</form>
	

	      
	    </div>
	  </div>
	</div>
</div>
<script src="../js/app.js"></script>
<script src="../js/busca.js"></script>
<style>
	select{
		width: 100%;
	}
	.produto{
		display: inline-block;
		direction: column;

	}

	.item{
		display: inline-block;
		direction: column;
		background-color: lightgreen;
		width: 10%;
		padding:0 15px;

	}

	.container{
		display: inline-block;
		width:99.5%;
		font-weight: bold;
		margin: -1px 5px;
		padding: 1px;
		border: solid 1px lightgray;
		font-family: Poppins;
		font-size: 14px;
		background-color: lavender;
	}
	.titulo{
		display: inline-block;
        justify-content: center;
		font-family: Poppins;
		background-color: #00539C;
		text-align: center;
		width: 98%;
		padding: 10px;
		height: 40px;
		margin: 10px 1%;
		letter-spacing: 5px;
		color: white;
	}
	
	.button{
		padding:5px 10px;
		width: 100px;
		background: dodgerBlue;
		color: #FFF;
        border-radius:10px;
	}
	.button2{
		padding:5px 10px;
		background: #ff3333;
		color: #FFF;
        border-radius:10px;
	}
	.botao_fechar{
		display: inline-block;
		width: 98%;
		background-color:#00539C; 
		padding: 10px 5px;
		/*margin:  3px 2px;*/
		text-align: right;
        border-radius:10px;
	}
	
	.id{
		display: inline-block;
		width:99%;
		background-color:white; 
		padding: 10px;
		margin:  3px 4px;
		height:0 auto;
	}
	.loja{
		display: inline-block;
		width:99%;
		background-color:white; 
		padding: 10px;
		margin:  3px 4px;
		height:0 auto;
	}
	.solicitante{
		display: inline-block;
		width: 99%;
		background-color:white; 
		padding: 10px;
		margin:3px 4px;
		height:0 auto;
		
	}
	.tecnico{
		display: inline-block;
		width:99%;
		background-color: white;
		padding: 10px;
		margin: 3px 4px;
		height:0 auto;
	}
	.prioridade{
		display: inline-block;
		width: 99%;
		background-color:white;
		padding: 10px;
		margin: 3px 4px;
		height:0 auto;
	}
	.status_chamado{
		display: inline-block;
		width: 99%;
		background-color:white;
		padding: 10px;
		margin: 3px 4px;
		height:0 auto;
	}
	.data{
		display: inline-block;
		width:99%;
		background-color:white; 
		padding: 10px;
		margin:  3px 4px;
		height:0 auto;
	}
	.defeito_reclamado{
		display: inline-block;
		width: 99%;
		background-color:white;
		padding: 10px;
		margin: 3px 4px;
		height:0 auto;
	}
	.mensagem{
		display: inline-block;
		width: 99%;
		background-color:white; 
		padding: 10px;
		margin:3px 4px;
		height:0 auto;
	}
	.avaliacao_tecnico
	{
		display: inline-block;
		width:99%;
		background-color:white; 
		padding: 10px;
		margin:  3px 4px;
		height:0 auto;
	}
	.pendencia{
		display: inline-block;
		width: 99%;
		background-color:white; 
		padding: 10px;
		margin:3px 4px;
		height:0 auto;
		
	}
	.estoque{
		display: inline-block;
		direction: column;
		width: 99.9%;
		background-color:white;
		padding: 5px;
		}
		
	.w3-container1{
		width: 100%;
	}
	.chamado{
		display: inline-block;
		width: 99%;
		background-color: white;
		padding: 10px;
		margin:3px 4px;
		height:0 auto;
	}
	.input{
		width: 100%;
		font-size: 15px;
	}
	.atendimento{
		width: 99%;
		background-color: white;
		padding: 5px;
		margin: 0 5px;
	}
	.atend_select{
		width: 99.7%;
	}

@media only screen and (min-width: 1250px) {
	select{
		width: 100%;
	}
	.botao_produto{
		margin-left: -0.5%;
		margin-top: -5%;

	}
	.container{
		display: inline-block;
		width:99%;
		margin-left: 5px;
		border: solid 1px dodgerBlue;
	}
	.button{
		padding:5px 15px;
		background: dodgerBlue;
		color: #FFF;
		border-radius: 10px;
	}
	.botao_fechar{
		display: inline-block;
		width:99%;
		background-color:#00539C; 
		padding: 10px;
		margin:  3px 5px;
		text-align: right;
	}
	.titulo{
		display: inline-block;
       	font-family: Helvetia,Poppins;
		background-color: #00539C;
		text-align: center;
		width: 99%;
		padding: 10px;
		margin: 5px ;
		letter-spacing: 5px;
		color: white;
	}
	
	.id{
		display: inline-block;
		width: 15%;
		background-color:white;
		border:solid 1px lightgray; 
		padding: 10px;
		margin:  3px 4px;
		/*height:0 auto;*/
	}
	.loja{
		display: inline-block;
		width:27%;
		background-color:white;
		border:solid 1px lightgray; 
		padding: 10px;
		margin:  3px 4px;
		/*height:0 auto;*/
	}
	.solicitante{
		display: inline-block;
		width: 39.5%;
		background-color:white;
		border:solid 1px lightgray; 
		padding: 10px;
		margin:3px 4px;
		/*height:0 auto;*/
		
	}
	.tecnico{
		display: inline-block;
		width:31%;
		background-color: white;
		border:solid 1px lightgray;
		padding: 10px;
		margin: 3px 4px;
		/*height:0 auto;*/
	}
	.prioridade{
		display: inline-block;
		width: 27%;
		background-color:white;
		border:solid 1px lightgray;
		padding: 10px;
		margin: 3px 4px;
		/*height:0 auto;*/
	}
	.status_chamado{
		display: inline-block;
		width: 39.5%;
		background-color:white;
		border:solid 1px lightgray;
		padding: 10px;
		margin: 3px 4px;
		/*height:0 auto;*/
	}
	.data{
		display: inline-block;
		width:22.6%;
		background-color:white; 
		border:solid 1px lightgray;
		padding: 10px;
		margin:  3px 4px;
		/*height:0 auto;*/
	}
	.defeito_reclamado{
		display: inline-block;
		width: 99.5%;
		background-color:white;
		border:solid 1px lightgray;
		padding: 10px;
		margin: 3px 4px;
		/*height:0 auto;*/
	}
	.mensagem{
		display: inline-block;
		width: 99.5%;
		background-color:white;
		border:solid 1px lightgray; 
		padding: 10px;
		margin:3px 4px;
		/*height:0 auto;*/
	}
	.avaliacao_tecnico
	{
		display: inline-block;
		width:99.5%;
		background-color:white; 
		border:solid 1px lightgray;
		padding: 10px;
		margin:  3px 4px;
		/*height:0 auto;*/
	}
	.pendencia{
		display: inline-block;
		width: 47.5%;
		background-color:white; 
		border:solid 1px lightgray;
		/*padding: 10px;*/
		/*margin:3px 5px;*/
		/*height:0 auto;*/
		
	}
	
	.input{
		width: 100%;
	}
	.atendimento{
		display: inline-block;
		width: 50.71%;
		background-color: white;
		border:solid 1px lightgray;
		padding: 12px;
		margin: 0 5px;
	}
	.atend_select{
	  width: 30%;
	}
}
/*
@media screen and (max-width: 768px){
	.botao_produto{
		margin-left: -0.5%;
		margin-top: -5%;
	}
	.botao_produto{
		margin-left: -3%;
		margin-top: -3%;
		
	}
	.resultado{
		width: 49.6%;
		
	}
}
@media screen and (max-width: 574px){
	.botao_r_produto{
		margin-left: 20%;
		margin-top: -5%;
	}
	.botao_produto{
		margin-left: -3%;
		margin-top: -3%;
		
	}
	.resultado{
		width: 32.5%;
		
	}
}
@media screen and (min-width: 320px){
	.botao_r_produto{
		margin:-16% 36.5%;
		
	}
	.botao_produto{ 
		margin: -16% -1.5%;
		
	}
	.resultado{
		width: 49%;
		padding: 20px;
		margin: 3px 0;
	}
	.button_inserir{
		margin: 0 50%;
		padding-top: -15px;
	}

}
@media screen and (min-width: 375px){
	.botao_r_produto{
		margin: -14.5% 35%;
	}
	.botao_produto{ 
		margin: -14.5% -1%;
		
	}
	.resultado{
		width: 49%;
		padding: 20px;
		margin: 3px 0;
	}
	.button_inserir{
		margin: 0 50%;
		padding: -20px 0;
	}
	
}
@media screen and (min-width: 411px){
	.botao_r_produto{
		margin: -13% 35%;
	}
	.botao_produto{ 
		margin: -13% -1%;
		
	}
	.resultado{
		width: 49%;
		padding: 20px;
		margin: 3px 0;
	}
	.button_inserir{
		margin: 0 50%;
		padding: -20px 0;
	}
	
}
@media screen and (min-width: 568px){
	.botao_r_produto{
		margin: -8.5% 35%;
	}
	.botao_produto{ 
		margin: -8.5% -0.5%;
		
	}
	.resultado{
		width: 49.6%;
		padding: 20px;
		margin: 3px 0;
	}
	.button_inserir{
		margin: 0 50%;
		padding: -20px 0;
	}
	
}
@media screen and (min-width: 731px){
	.botao_r_produto{
		margin: -6.8% 25%;
	}
	.botao_produto{ 
		margin: -6.8% 0.5%;
		
	}
	.resultado{
		width: 49.6%;
		padding: 20px;
		margin: 3px 0;
	}
	.button_inserir{
		margin: 0 50%;
		padding: -20px 0;
	}
	
}
@media screen and (min-width: 768px){
	.botao_r_produto{
		margin: -6.8% 25%;
		font-size: 18px;
	}
	.botao_produto{ 
		margin: -6.8% 0.5%;
		font-size: 18px;
	}
	.resultado{
		width: 49.6%;
		padding: 20px;
		margin: 3px 0;

	}
	.button_inserir{
		margin: 0 50%;
		padding: -20px 0;
		font-size: 18px;
	}
	.botao_fechar{
		font-size: 18px;

	}
	
}
@media screen and (min-width: 822px){
	.botao_r_produto{
		margin: -6.2% 25%;
	}
	.botao_produto{ 
		margin: -6.2% 0.5%;
		
	}
	.resultado{
		width: 49.6%;
		padding: 20px;
		margin: 3px 0;
	}
	.button_inserir{
		margin: 0 50%;
		padding: -20px 0;
	}
	
}
	
</style>