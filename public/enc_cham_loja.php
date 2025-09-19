<?php
	require_once('../persistence/controller.php');
	require_once('../template/loja_main_template.php');
	$id = $_GET['id'];
	date_default_timezone_set('America/Sao_Paulo');
				$date = date('d-m-Y H:i');
	
?>
 <link rel="stylesheet" type="text/css" href="../css/style.css">
 
 <div class="titulo">
	<p>ENCERRAR CHAMADO</p>
</div>
<div class="container">
	<form action="../persistence/crud_loja.php" method="get">
		<?php foreach ($var_select as $row) {?>			

			<div class="id">
				<label>Id Chamado</label><br>
				<input class="input" type="text" name="id_chamado" value="<?php echo $row['id'];?>" readonly>
			</div>
			<div class="id">
				<label>Abertura Chamado</label><br>
				<input class="input" type="text" name="" value="<?php echo date('d/m/Y H:m', strtotime($row['data_abertura_chamado']));?>" readonly>
			</div>
					
			<div class="loja">
				<label>loja</label><br>
				<input class="input" type="text" name="loja"  value ="<?php echo $row['loja'];?>" readonly>
			</div>
			<div class="solicitante">
				<label>Solicitante</label><br>
				<input class="input" type="text" name="solicitante" value="<?php echo $row['solicitante'];?>" readonly>
			</div>
			<div class="defeito_reclamado">
				<label>Solicitação</label><br>
				<input class="input" type="text" name="defeito_reclamado" readonly required value="<?php echo $row['reclamado'];?>">
			</div>
			<div class="tecnico">
				<label>Técnico Avaliador</label><br>
				<select  name="id_tecnico">
					<option  value="<?php echo $row['id_tecnico'];?>">
						<?php echo $row['nome'];?>
					</option>
				</select>
			          
			</div>
							
			<div class="avaliacao_tecnico">
				<label>Avaliação Técnica</label><br>
				<input class="input" type="text" name="avaliacao" maxlength="150" readonly required="" value="<?php echo $row['avaliacao_tecnico'];?>">
			</div>
			
			<div class="mensagem">
				<label>Solução Técnica</label><br>
				<textarea  class="input" name = "solucao" cols="4" rows="5" readonly maxlength = "7500"  required=""><?php echo $row['solucao'];?></textarea>
			</div>
		
			<input type="hidden" name="code" value="2">
			<input type="hidden" name="id_chamado" value="<?php echo $row['id'];?>" readonly>
			<input type="hidden" name="status" value="1">
			<input type="hidden"name="data_fechamento" value="<?php echo $date;?>">
			<input type="hidden" name="status_chamado" value="5">
			<input class="input" type="hidden" name="pendencia"value = "<?php echo $row['pendencia'];?>">

			<div class="atendimento">
				<label>Atendimento</label><br>
				<select class="atend_select" required="" name="cod_atend">
					<option value ="<?php echo $row['id_atendimento'];?>"><?php echo $row['descricao'];?></option>
					<!-- <option value="1">Externo</option>
					<option value="2">Remoto</option> -->
				</select>
			</div>
			<div class="botao_fechar">
				<input class = "button"type="submit" name=""  value="Encerrar Chamado">	
			</div>
		<?php }?>
	</form>

</div>
<script src="../js/app.js"></script>
<script src="../js/busca.js"></script>

<style>
	select{
		width: 100%;
	}
	.botao_produto{
	margin-left: -10%;
	margin-top: -5.8%;
	}
	.container{
	display: inline-block;
	width: 99%;
	margin-left: 0.5%;
	}
	
	.produto{
		margin: 0.5%;
		width:  40%;
	}
	.desc{
		width: 57.5%;
		margin: 0 ;
		border-color: lavender;
	}
	.dados
	{
		font-weight: normal; word-spacing: 35%;
	}
	.atendimento{
		padding-left: 10px;
	}
	.atend_select{
	  width: 30%;
	}
	
	.button{
		padding:5px 15px;
		background: #FF6347;
		color: #FFF;
		display: inline-block;
		direction: column;
        border-radius: 10px ;
		border: 1px solid snow
	}
	.botao_fechar{
		display: inline-block;
		width: 100%;
		background-color:#00539C; 
		;
		padding: 10px;
		margin:  3px 1px;
		height:0 auto;
		text-align: right;
                
	}
	.titulo{
		margin-bottom: -1%;
		margin-left: 0.6%;
		display: inline-block;
		direction:column;
        justify-content: center;
		font-family: Poppins;
		background-color: #00539C;
		text-align: center;
		width: 99%;
		/*height: 10%;*/
		padding: 1%;
		letter-spacing: 5px;
		color: white;
	}
	.container{
		display: inline-block;
		direction:column;
		width:99%;
		margin:  15px 0.6%;
		border: solid 1px dodgerBlue;
		font-weight:32.5ld;
		background-color: snow;
		padding: 0.5%;
		font-family: Poppins;
	}
	.id{
		display: inline-block;
		direction:column;
		width:32.5%;
		background-color:white; 
		padding: 0.5%;
		margin:  3px 1px;
		height:0 auto;
	}
	.loja{
		display: inline-block;
		direction:column;
		width:16.6%;
		background-color:white; 
		padding: 0.5%;
		margin:  3px 1px;
		height:0 auto;
	}
	.solicitante{
		display: inline-block;
		direction:column;
		width: 16.6%;
		background-color:white; 
		padding: 0.5% ;
		margin:3px 1px;
		height:0 auto;
	}
	.tecnico{
		display: inline-block;
		direction:column;
		width:13.9%;
		background-color: white;
		padding: 0.5%;
		margin: 3px 1px;
		height:0 auto;
	}
	.prioridade{
		display: inline-block;
		width: 32.5%;
		direction:column;
		background-color:white;
		padding: 0.5%;
		margin: 3px 1px;
		height:0 auto;
	}
	.status_chamado{
		display: inline-block;
		direction:column;
		width: 32.5%;
		background-color:white;
		padding: 0.5%;
		margin: 3px 1px;
		height:0 auto;
	}
	.data{
		display: inline-block;
		width:32.5%;
		background-color:white; 
		padding: 0.5%;
		margin:  3px 1px;
		height: 0 auto;
	}
	.defeito_reclamado{
		display: inline-block;
		direction:column;
		width: 85.3%;
		background-color:white;
		padding: 0.5%;
		margin: 3px 1px;
		height:0 auto;
	}
	.equipamento{
		display: inline-block;
		direction:column;
		width: 32.5%;
		background-color:white;
		padding: 0.5%;
		margin: 3px 1px;
		height:0 auto;
	}
	.mensagem{
		display: inline-block;
		direction:column;
		width: 99.7%;
		background-color:white; 
		padding: 0.5%;
		margin:3px 1px;
		height:0 auto;
	}
	.avaliacao_tecnico
	{
		display: inline-block;
		direction:column;
		width:99.7%;
		background-color:white; 
		padding: 0.5%;
		margin:  3px 1px;
		height:0 auto;
	}
	.observacao{
		display: inline-block;
		direction:column;
		width: 32.5%;
		background-color:white; 
		padding: 0.5%;
		margin:3px 1px;
		height:0 auto;
	}
	.desc{
		width: 100%;
		margin: 0.5% ;
		padding:0.5%;
		display: inline-block;
		direction: column;
		background-color: lightgreen;
		border-bottom: solid lightgray;
	}
	.dados
	{
		font-weight: normal; word-spacing: 25%;
	}

	.chamado{
		display: inline-block;
		width: 99.7%;
		background-color: #A9F5A9;
		padding: 10px;
		margin:3px 1px;
		height:0 auto;
	}
	.input{
		width: 100%;
		text-align: left;
	}
	.solucao{
		width: 99.7%;
		height: 50px;
		text-align: left;
	}
	.atendimento{
		width: 99.7%;
		/*background-color: #A9F5A9;*/
		padding: 5px;
	}
	.atend_select{
		width: 99.7%;
	}

@media screen and (max-width: 1023px){
	.id{
		display: inline-block;
		direction:column;
		width:99.7%;
		background-color:white; 
		padding: 0.5%;
		margin:  3px 1px;
		height:0 auto;
	}
	.loja{
		display: inline-block;
		direction:column;
		width:99.7%;
		background-color:white; 
		padding: 0.5%;
		margin:  3px 1px;
		height:0 auto;
	}
	.solicitante{
		display: inline-block;
		direction:column;
		width: 99.7%;
		background-color:white; 
		padding: 0.5% ;
		margin:3px 1px;
		height:0 auto;
	}
	.tecnico{
		display: inline-block;
		direction:column;
		width:99.7%;
		background-color: white;
		padding: 0.5%;
		margin: 3px 1px;
		height:0 auto;
	}
	.prioridade{
		display: inline-block;
		width: 99.7%;
		direction:column;
		background-color:white;
		padding: 0.5%;
		margin: 3px 1px;
		height:0 auto;
	}
	.status_chamado{
		display: inline-block;
		direction:column;
		width: 99.7%;
		background-color:white;
		padding: 0.5%;
		margin: 3px 1px;
		height:0 auto;
	}
	.data{
		display: inline-block;
		width:99.7%;
		background-color:white; 
		padding: 0.5%;
		margin:  3px 1px;
		height: 0 auto;
	}
	.defeito_reclamado{
		display: inline-block;
		direction:column;
		width: 99.7%;
		background-color:white;
		padding: 0.5%;
		margin: 3px 1px;
		height:0 auto;
	}
	.mensagem{
		display: inline-block;
		direction:column;
		width: 99.7%;
		background-color:white; 
		padding: 0.5%;
		margin:3px 1px;
		height:0 auto;
	}
	.avaliacao_tecnico
	{
		display: inline-block;
		direction:column;
		width:99.7%;
		background-color:white; 
		padding: 0.5%;
		margin:  3px 1px;
		height:0 auto;
	}
	.observacao{
		display: inline-block;
		direction:column;
		width: 99.7%;
		background-color:white; 
		padding: 0.5%;
		margin:3px 1px;
		height:0 auto;
	}
	.input{
		width: 100%;
		text-align: left;
	}
}
</style>