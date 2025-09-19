<?php
	require_once('../persistence/controller.php');
	require_once('../template/chamado.php');
?>
<link rel="stylesheet" type="text/css" href="../css/style.css">
<script src="../js/app.js"></script>
<script src="../js/busca.js"></script>

<div class="titulo"><p>ABERTURA DE CHAMADO</p></div>
<div class="container">
	<form action="../persistence/crud.php" method="GET">
	<div>Dados Pessoais</div>
		<div class="loja">
			<label>loja</label><br>
			<select class="select" required="required" name="id">
				<option></option>
				<?php foreach ($var_loja as $row) { ?>
				<option value="<?php echo $row['id'];?>"><?php echo $row['loja'];?></option>	
				<?php }?>
			</select>
		</div>
		<div class="tecnico" >
			<label>Técnico</label><br>

			<select class="select" required="required" name="id_tecnico">
			 <option value="12">Validando</option>
					<?php foreach ($var_tec as $row) {?>
			   	<option value="<?php echo $row['id'];?>"><?php echo $row['nome'];?></option>
					<?php }?>
			 </select>
		</div>
		<div class="solicitante">
			<label>Solicitante</label><br>
			<input class="input" type="text" name="solicitante" placeholder="solicitante" required="">
		</div>
		<div class="prioridade">
			<label>Prioridade</label><br>
			<select class="select" required="required" name="id_priore">
				<option value="1">Normal</option>
				<?php foreach ($var_priore as $priore) {?>
					<option class = "datachamado" value="<?php echo $priore['id'];?>"><?php echo $priore['prioridade'];?></option>
				<?php }?>
			</select>
		</div>
		<div class="data">
			<label>Atendimento</label><br>
			<select required="" name="atendimento" style="width: 190px;">
				<option></option>
				<option value = "1">Externo</option>
				<option value = "2">Remoto</option>
			</select>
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
		     <input class="button" type="submit" name=""  value="Salvar loja">
		</div>
		<hr>
	</form>
</div>

<div class="container">
	<form action="#" method="GET">
	<div>Dados do Equipamento</div>
		<div class="loja">
			<label>Tipo Equipamento</label><br>
			<select class="select" required="required" name="id" id="mySelectBox">
				<option></option>
				<option value="1">Computador</option>
				<option value="2">Notebook</option>	
				<option value="3">Impressora</option>	
				<option value="4">Nobreak</option>	
				
			</select>

			<!-- <div class="Descrição do Equipamento">
				<label>Descrição do Equipamento</label><br>
				<input class="input" type="text" name="descricao_equipa" placeholder="" required="">
			</div> -->
		</div>
		
		<div class="solicitante">
			<label>Fabricante</label><br>
			<input class="input"  id="myTextBox1" type="text" name="fabricante_equipa" maxLength ="36"placeholder="" required="">
		</div>

		<div class="descricao_equipa">
			<label>Descrição do Equipamento</label><br>
			<input class="input"  id="myTextBox2" type="text" name="Descricao_equipa" maxLength ="73" placeholder="" required="">
		</div>
		
		<div class="solicitacao">
			<label>Observação</label><br>
			<input text=""class="input"  id="myTextBox3" name ="observacao_equipa" placeholder="" maxlength="255"></textarea>

			<input class="datachamado" type="hidden" readonly name="data" value="<?php 
			date_default_timezone_set('America/Sao_Paulo');
			$date = date('d-m-Y H:i');
			echo $date;?>">
		</div>
		<div>
			<input type="hidden" name="status" value="1">
			<input type="hidden" name="status_chamado" value="4">
			<input type="hidden" name="code" value="100">
		</div>
		<div class="botao_fechar">
		<input class="button" type="button" name=""  value = "Limpar" onclick="limparCampos()">
		<input class="button" type="submit" name=""  value="Gerar Chamado">
		</div>
		<hr>
	</form>
</div>
<script>
        function limparCampos() {
            // Limpa o campo de texto
            document.getElementById('myTextBox1').value = '';
			document.getElementById('myTextBox2').value = '';
			document.getElementById('myTextBox3').value = '';
            
            // Reseta a caixa de seleção para o valor inicial (primeira opção)
            document.getElementById('mySelectBox').selectedIndex = 0;
        }
    </script>

<style>
	.select{
		width: 100%;
	}
	.titulo{
		display:block;
		margin-left: auto;
		margin-right: auto;
		color: white;
		margin-left:  1%;
		font-weight: bold;
		font-family: Poppins;
		background-color: #00539C;
		text-align: center;
		width: 98%;
		padding: 5px 0;
		letter-spacing: 10px;
	}
	.container
	{
		display: inline-block;
		width:98%;
		margin: 10px;
		border: solid 1px;
		padding: 10px;
		border: solid 1px lightgray;
		background-color: snow;
	}
	.datachamado{
		width: 120px;
	}
	.button{
		padding:5px 15px;
		background: dodgerblue;
		color: #FFF;
		border-radius: 10px;
	}
	.botao_fechar{
		display: inline-block;
		width:99%;
		background-color:#00539C; 
		padding: 10px;
		margin:  3px 4px;
		height: 50px;
		padding: 10px;
		text-align: right;
	}
	
	
	.data{
		display: inline-block;
		width:16%;
		background-color:white; 
		padding: 10px;
		margin:  3px 4px;
		height:0 auto;
	}
	.loja{
		display: inline-block;
		width:15%;
		background-color:white; 
		padding: 10px;
		margin:  3px 4px;
		height:0 auto;
	}
	.tecnico{
		display: inline-block;
		width:20.7%;
		background-color: white;
		padding: 10px;
		margin: 3px 4px;
		height:0 auto;
	}
	.solicitante{
		display: inline-block;
		width: 28.3%;
		background-color:white; 
		padding: 10px;
		margin:3px 4px;
		height:0 auto;
		
	}
	.descricao_equipa{
		display: inline-block;
		width: 54%;
		margin-left: -5px;
	}
	.prioridade{
		display: inline-block;
		width: 15%;
		background-color:white;
		padding: 10px;
		margin: 3px 4px;
		height:0 auto;
	}
	
	.solicitacao{
		display: inline-block;
		width: 99%;
		background-color:white; 
		padding: 10px;
		margin:3px 4px;
		height:0 auto;
	}
	.estoque{
		display: inline-block;
		width: 97%;
		background-color:white;
		padding: 10px;
		margin:3px 4px;
		height:0 auto;
	}
	.chamado{
		display: inline-block;
		width: 97%;
		background-color: white;
		padding: 10px;
		margin:3px 4px;
		height:0 auto;
	}
	.input{
		width: 100%;
	}
	
@media screen and (max-width: 1250px){
	.titulo{
		margin: 10px;
		display: inline-block;
        justify-content: center;
		font-family: Helvetica;
		text-align: center;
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
		background-color:snow; 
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
	.descricao_equipa{
		display: inline-block;
		width: 100%;
		/* margin-left: -5px; */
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