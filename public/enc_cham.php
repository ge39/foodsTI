<?php
	require_once('../persistence/controller.php');
	require_once('../template/main_template.php');
	$id = $_GET['id'];
	date_default_timezone_set('America/Sao_Paulo');
				$date = date('d-m-Y H:i');
	
?>
 <link rel="stylesheet" type="text/css" href="../css/style.css">
 
 <div class="titulo">
	<p>ENCERRAR CHAMADO</p>
</div>
<div class="container">
	<form action="../persistence/crud.php" method="get">
		<?php foreach ($var_select as $row) {?>			
			<input type="hidden" name="code" value="2">
			<input type="hidden" name="status" value="4">
			<div class="id">
				<label>Id Chamado</label><br>
				<input class="input" type="text" name="id_chamado" value="<?php echo $row['id'];?>" readonly>
			</div>
			<div class="id">
				<label>Data</label><br>
				<input class="input" type="text" name="" value="<?php echo date('d/m/Y H:m', strtotime($row['data_abertura_chamado']));?>" readonly>
			</div>
			<div class="loja">
				<label>loja</label><br>
				<input class="input" type="text" name="loja"  value ="<?php echo $row['loja'];?>" readonly>
				<input class="input" type="hidden" name="id_loja"  value ="<?php echo $row['id_loja'];?>" readonly>
			</div>
			<div class="solicitante">
				<label>Solicitante</label><br>
				<input class="input" type="text" name="solicitante" value="<?php echo $row['solicitante'];?>" readonly>
			</div>
			<div class="tecnico">
                  
                   <label>Técnico</label><br>
                    <div style="background-color:red;color:white;padding: 2px;margin:2px;">
                    	<?php echo $_GET['mensagem'];?>
                    </div> 
				<select name="id_tecnico">      
                    <option value="<?php echo $row['id_tecnico'];?>"><?php echo $row['nome'];?></option>
					
					<?php foreach ($var_tec as $tecnico) { ?>
						<option value ="<?php echo $tecnico['id'];?>"><?php echo $tecnico['nome'];?> <?php } ?>
						</option>
				</select>
			</div>
			<div class="prioridade">
				<label>Prioridade</label><br>
				<input type="text" name="priore" readonly value="<?php echo $row['prioridade'];?>">
			</div>
			<div class="status_chamado">
				<label>Status</label><br>
				<select required="required" name="status_chamado">
					<option value="1">Concluido</option>
				</select>
			</div>
			
			<div class="div-imagem">
				<div style="background-color: snow;heigth:20px;padding:2px 4px;">
				<label>Dados do Equipamento</label><br>
				<input class="" type="text" name="" readonly value="<?php echo $row['tipo_equipa']; ?>">
				<input class="" type="text" name="" readonly value="<?php echo $row['descricao_equipa']; ?>">
				<input class="" style="width:250px;" type="text" name="" readonly value="<?php echo $row['fabricante_equipa']; ?>">
				</div>
				<label>Outras Descriçoes</label><br>
				<textarea id="meuTextarea" maxlength="600" oninput="contarCaracteres()" rows="12" cols="88" name="obs"><?php echo $row['observacao_equipa'];?></textarea>
			</div>
			<div class="atua-tecnico">
				<div class="defeito_reclamado">
					<label>Solicitação do loja</label><br>
					<textarea class ="input" rows="4" cols="5" maxlenght = "76"name="defeito_reclamado"><?php echo $row['reclamado'];?></textarea>
				</div>
				<div class="avaliacao_tecnico">
					<label>Avaliação Técnica</label><br>
					<input class="input" type="text" name="avaliacao" maxlenght = "100" value="<?php echo $row['avaliacao_tecnico'];?>">
				</div>
				<div class="mensagem">
					<label>Solução Técnica</label><br>
					<textarea class ="input" rows="4" cols="5" maxlength = "7500" name="solucao"><?php echo $row['solucao'];?></textarea>
				</div>
			</div>
			<!-- <div class="data"> -->
				<!-- <label>Data Fechamento</label><br> -->
				<input class="input" type="hidden" readonly name="data_fechamento" value="<?php echo $date;?>">
			<!-- </div> -->
			<div class="equipamento">
				<label>Equipamento Associado a Chamado</label></br>
				
				<select name="equipamento" >
					<option></option>
					<?php foreach($var_equipamento as $equip) { ?>
						<option value="<?php echo $equip['id_equip'];?>"><?php echo ucwords($equip['desc_equip']);?> <?php } ?></option>
					
				</select>
			</div>
			
			<div class ="produto_util" >
				<p>Ìtens Utilizado no Chamado</p>
		       	<?php foreach ($var_utilizado as $util) { ?>
					<div class="resultado">
						<ul>
							<li>
								<?php echo "Item: ".$util['descricao'];?>
							</li>
							<li>
								<?php echo " Qtde: ".$util['qtde'];?>
							</li>
						</ul>
				 			
					</div>
				 <?php }?>	
			</div>
		
			<div class="observacao">
				<label>Qual a Pendência</label><br>
				<input class="input" type="text" name="pendencia" maxlength="140" value = "<?php echo $row['pendencia'];?>"required="">
			</div>
			<div class="atendimento">
				<label>Atendimento</label><br>
				<select class="atend_select" required="" name="cod_atend">
					<option value ="<?php echo $row['id_atendimento'];?>">
                    
                    <?php if ($row['descricao'] == "E"){
                        echo "Externo";
                        }else{
                        echo "Remoto" ;
                        }
                    ?>                    
                    </option>
					<option value="1">Externo</option>
					<option value="2">Remoto</option>
				</select>
			</div>
			<div class="botao_fechar">
			<a href='print_servico.php?id=<?php echo $id;?> ' class="button" target= "_blank">Imprimir Relatório</a>
				<input class = "button"type="submit" name=""  value="Encerrar Atendimento">	
			</div>
		<?php }?>
	</form>

</div>
<script src="../js/app.js"></script>
<script src="../js/busca.js"></script>

<style>
	
	.produto{
		display: inline-block;
		direction: column;

	}

	.item{
		display: inline-block;
		direction: column;
		background-color: white;
		width: 10%;
		padding:0 15px;

	}
	
	.produto_util{
		display: inline-block;
		direction: column;
		width: 99%;
		background-color: lightblue;
		margin: -1px 5px;
		padding: 5px;

	}
	.utilizados{
		width: 95%;
	}
	.resultado{
		display: inline-block;
		direction: column;
		background-color: #ccffcc;
		width: 19.6%;
		padding:  1% 2.5%;
		margin: 0.1% 0;
		}
	.container{
		display: inline-block;
		direction: column;
		background-color: lavender;
		width:99.5%;
		font-weight: bold;
		margin: -1px 5px;
		padding: 1px;
		border: solid 1px lightgray;
		font-family: Poppins;
		font-size: 14px;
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
	.button_inserir{
		padding: 10px 25px;
		background: #009933;
		color: #FFF;
		font-family: poppins;
        border-radius:10px;

	}
	.button_remover{
		padding:10px 15px;
		margin-left: 30px;
		background: #ff3333;
		color: #FFF;
		font-family: poppins;
                border-radius:10px;
	}
	.botao_produto{
		display: inline-block;
		direction: column;
		margin: -45px 0;
		width: 100px;

	}
	.botao_r_produto{
		display: inline-block;
		direction: column;
		margin: -45px 120px;
		width: 100px;
		
	}
	.button{
		padding:5px 10px;
		width: 230px;
		background: dodgerblue;
		 color: white; 
		font-size:18px;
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
		width: 99%;
		background-color:#00539C;  
		padding: 10px ;
		margin:  3px 2px;
		height:0 auto;
		text-align: right;
        border-radius:10px;
		font-weight: normal;
	}
	
	.id{
		display: inline-block;
		width:97%;
		background-color:white; 
		padding: 10px;
		margin:  3px 4px;
		height:0 auto;
	}
	.loja{
		display: inline-block;
		width:97%;
		background-color:white; 
		padding: 10px;
		margin:  3px 4px;
		height:0 auto;
	}
	.solicitante{
		display: inline-block;
		width: 97%;
		background-color:white; 
		padding: 10px;
		margin:3px 4px;
		height:0 auto;
		
	}
	.tecnico{
		display: inline-block;
		width:97%;
		background-color: white;
		padding: 10px;
		margin: 3px 4px;
		height:0 auto;
	}
	.prioridade{
		display: inline-block;
		width: 97%;
		background-color:white;
		padding: 10px;
		margin: 3px 4px;
		height:0 auto;
	}
	.observacao{
		display: block;
		margin-left: auto;
		margin-right: auto;
		width: 97%;
	}
	.atua-tecnico{
		width: 97%;
		display:block;
		border: solid 1px dodgerblue;
		margin-left: auto;
		margin-right: auto;
		margin-bottom: 10px;
	}
	.div-imagem{
		display: block;
		border: solid 1px;
		direction: column;
		/*float: right; */
		width: 96%;
		margin-left:  auto;
   		margin-right: auto ;
   		margin-bottom: 10px;
		padding: 5px;
		/* background-color: dodgerblue; */
		/*height: 90%;*//
	}
	 .imagem{
		display: block;
    	margin-left:  auto;
   		margin-right: auto ;
   		width: 100%;
   		/*height: 90%;*/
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
	.equipamento{
		display: block;
		margin-left: auto;
		margin-right: auto;
		margin-bottom: 10px;
		width:97%;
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
	select{
		width: 100%;
	}
	.atendimento{
		width: 98.5%;
		background-color: white;
		padding: 5px;
		margin: 0 5px;
	}
	.atend_select{
		width: 99.7%;
	}


@media screen and (min-width: 1250px) {
	.produto{
		display: inline-block;
		direction: column;

	}

	.item{
		display: inline-block;
		direction: column;
		/*background-color: white;*/
		width: 10%;
		padding:0 15px;
	}
	.produto_util{
		display: inline-block;
		direction: column;
		width: 98.5%;
		/*background-color: white;*/
		margin: -1px 5px;
		padding:6px 5px;
	}
	.utilizados{
		width: 95%;
	}
	.resultado{
		display: inline-block;
		direction: column;
		background-color: #ccffcc;
		width: 19.6%;
		padding:  1% 2.5%;
		margin: 0.1% 0;
		}
	.button_inserir{
		padding: 10px 25px;
		background: #009933;
		color: #FFF;
		font-family: poppins;
        border-radius:10px;
	}
	.button_remover{
		padding:10px 15px;
		margin-left: 30px;
		background: #ff3333;
		color: #FFF;
		font-family: poppins;
        border-radius:10px;
	}
	.botao_produto{
		display: inline-block;
		direction: column;
		margin: -45px 0;
		width: 100px;
	}
	.botao_r_produto{
		display: inline-block;
		direction: column;
		margin: -45px 120px;
		width: 100px;
	}
	.titulo{
		display: inline-block;
       	font-family: Poppins;
		text-align: center;
		width: 99%;
		padding: 10px;
		margin: 5px 10px;
		letter-spacing: 5px;
		color: white;
	}
	.container{
		display: inline-block;
		width:99%;
		margin: 0px 10px;
		border: solid 2px dodgerblue;
		font-weight: bold;
	}
	.id{
		display: inline-block;
		direction: column;
		width:165px;
		margin:  3px 4px;
	}
	.loja{
		display: inline-block;
		width: 120px;
		padding: 10px;
		margin:  3px 4px;
		/*height:0 auto;*/
	}
	.solicitante{
		display: inline-block;
		width: 165px;
		margin:3px 4px;
	}
	.tecnico{
		display: inline-block;
		width:200px;
		margin: 3px 4px;
	}
	.prioridade{
		display: inline-block;
		width: 180px;
		margin: 3px 4px;
	}
		.observacao{
		display: block;
		margin-left: auto;
		margin-right: auto;
		width: 98%;
		padding: 10px;
		background-color: white;
	}
	.atua-tecnico{
		width: 48.5%;
		float: left;
		border: solid 1px dodgerblue;
		margin-left: 5px;
	}
	.div-imagem{
		display: inline-block;
		direction: column;
		float: right; 
		width: 645px;
		margin-right: 20px; 
		padding: 5px;
		background-color: snow;
		height: 350px;
	}
	/* .imagem{
		display: block;
    	margin:  10px;
   		margin-right: auto ;
   		width: 96%;
   		height: 94%;
   	} */
	
	.status_chamado{
		display: inline-block;
		width: 240px;
		margin: 3px 4px;
	}
	.data{
		display: inline-block;
		width:22.6%;
		background-color:white; 
		padding: 10px;
		margin:  3px 4px;
		height:0 auto;
	}
	.defeito_reclamado{
		display: inline-block;
		direction: column;
		width: 98.5%;
		padding: 10px;
		margin: 3px 4px;
	}
	.mensagem{
		display: inline-block;
		direction: column;
		width: 98.5%;
		margin:3px 4px;
		padding: 10px
	}
	.avaliacao_tecnico
	{
		display: inline-block;
		direction: column;
		width:98.5%;
		padding: 10px;
		margin:  3px 4px;
		
	}

	.estoque{
		display: inline-block;
		width: 100%;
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
	.equipamento{
		display: block;
		margin-left: auto;
		margin-right: auto;
		width:98%;
		background-color: white;
	}
	.button{
		padding:5px 15px;
		margin-left: 10px;
		background: dodgerblue;
		color: #FFF;
		border-radius: 10px;
	}
	.botao_fechar{
		display: inline-block;
		width:99%;
		padding: 5px;
		margin:  3px 4px;
		height:0 auto;
		text-align: right;
	}
	.input{
		width: 100%;
	}
	.atendimento{
		padding-left: 10px;
	}
	.atend_select{
	  width: 30%;
	}
	select{
		display: block;
		padding: 0 5px;
		width: 99%;
	}
}
	
</style>
	