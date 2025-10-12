<?php
	 require_once('../template/main_template.php');
     require_once('../persistence/controller.php');
	 
	$id = $_GET['id'];
	$code = isset($_GET['code']) ? $_GET['code'] : null;
?>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" type="text/css" href="../css/style.css">
<div class="titulo">
	<p>EDITAR  CHAMADOS</p>
</div>

<div class="container">
	
	<form action="../persistence/crud.php" method="get">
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
				<select name="id_cliente" required="" >
					<option value = "<?php echo $row['id_cliente'];?>"><?php echo $row['cliente'];?></option>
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
                                                                          
					<?php foreach ($var_tec as $tecnico) { ?>
					<option value ="<?php echo $tecnico['id'];?>">
						<?php echo $tecnico['nome'];?> 
						<?php } ?>
					</option>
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
			
			<div class="status_chamado">
				<label>Status Chamado</label><br>
				<select name="status_chamado" required="">
                    <option value="
						<?php 
							if(!empty($code)){
								echo $row['id_chamado'];?>"><?php echo 'Reaberto';
							}else{
								echo $row['id_chamado'];?>"><?php echo $row['descricao_chamado'];
							}
						?>
					</option>
                    <option value="1">Atendido</option>
                    <option value="2">Em Atendimento</option>
                    <option value="3">Pendente</option>
                    <option value="6">Aguard-Peça</option>
                    <option value="7">Reaberto</option>
				</select>
			</div>
			<!-- <div class="data"> -->
				<!-- <label>Data Atual</label><br> -->
				<input class="input" type="hidden" readonly = "" name="atualizacao" value="<?php 
				date_default_timezone_set('America/Sao_Paulo');
				$date = date('d-m-Y H:i');
				echo $date;?>">
			<!-- </div> -->
			<div class="div-imagem">
				<div style="background-color: lightblue;height:60px;padding:4px ;">
				<label>Dados do Equipamento</label><br>
				<input class="" type="text" name=""  value="<?php echo $row['tipo_equipa']; ?>">
				<input class="" type="text" name=""  value="<?php echo $row['descricao_equipa']; ?>">
				<input class="" style="width:250px;" type="text" name=""  value="<?php echo $row['fabricante_equipa']; ?>">
				</div>
				<label>Outras Descriçoes</label><br>
				<textarea id="meuTextarea" maxlength="600" oninput="contarCaracteres()" rows="12" cols="91" name="observacao_equipa"><?php echo $row['observacao_equipa'];?></textarea>
			</div>
			<div class="atua-tecnico">
				<div class="defeito_reclamado">
					<label>Solicitação do loja</label><br>
					<textarea class ="input_solicitacao" rows="4" cols="5" maxlenght = "76"name="defeito_reclamado"><?php echo $row['reclamado'];?></textarea>
				</div>
				<div class="avaliacao_tecnico">
					<label>Avaliação Técnica</label><br>
					<textarea class ="input_avaliacao" rows="7" cols="5" maxlength = "255" name="avaliacao"><?php echo $row['avaliacao_tecnico'];?></textarea>
				</div>
				<div class="mensagem">
					<label>Solução Técnica</label><br>
					<textarea class ="input_solucao" rows="2" cols="5" maxlength = "500" name="solucao"><?php echo $row['solucao'];?></textarea>
				</div>
			</div>

	<!-- INICIOL-->
			<div class ="produto_util" >
				<p>Ìtens Utilizado no Chamado</p>
		       	<?php foreach ($var_utilizado as $util) { ?>
					<div class="resultado">
						<ul>
							<li>
								<?php echo"Item: ". $util['descricao'];?>
							</li>
							<li>
								<?php echo "Qtde: ".$util['qtde'];?>
							</li>
						</ul>
				 	</div>
				 <?php }?>	
			</div>
	<!-- fim INICIOL-->
			<div class="pendencia">
				<label>Qual a Pendência</label><br>
				<input class="input" type="text" name="pendencia" placeholder="Pendenciacao técnica" maxlength="60" value="<?php echo$row['pendencia'];?>">
			</div>
			<div class="atendimento">
				<label>Atendimento</label><br>
				<select class="atend_select" required="" name="atendimento">
					<option value = "<?php echo $row['id_atendimento'];?>"><?php echo $row['descricao'];?></option>
					<option value="1">Externo</option>
					<option value="2">Remoto</option>
				</select>
			</div> 
			<div class="botao_fechar">
				<button class="button" style="background-color: #218838; width:105px;height:35px;" id="botaoDesabilitado" enabled type="submit">Salvar</button>
				<a href='print_orcamento.php?id=<?php echo $id;?> ' class="button" target= "_self">Imprimir Relatório</a>
			</div>
		<?php }?>
		
	</form>
	
</div>
<!-- INICIO DO MODAL-->
		<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
	<body>

	<div class="w3-container">
	   <div class="botao_produto">
			<button onclick="document.getElementById('id01').style.display='block'" class="button">
				Adicionar 
			</button>
		</div>

	  <div id="id01" class="w3-modal">
	    <div class="w3-modal-content w3-animate-top w3-card-4">
	      
	      <header class="w3-container w3-teal"> 
	      	<!--botao fechar modal-->
	        <span onclick="document.getElementById('id01').style.display='none'" 
	        class="w3-button w3-display-topright">&times;</span>
	        <h4>Inserir Itens ao chamado</h4>
	      </header>
	      <div class="w3-container1">
			    <div class ="estoque">
<!--Inserir ítens no chamado<br>-->
				<div class="produto">
					<div class="dados">
						Produto Qtde 
					</div>
					<form action="../persistence/crud.php" method="">
						<select name="id_produto">
					 		<?php foreach ($var_produto as $etq) { ?>
					 			<option value = "<?php echo $etq['id_produto'];?>">
						 			<?php echo $etq['item'];?>
						 		</option>
						 	<?php }?>
						</select>
					 	<select class = "select" name="qtde">
					 		<option name="1">1</option>
					 		<option name="2">2</option>
					 		<option name="3">3</option>
					 		<option name="4">4</option>
					 		<option name="5">5</option>
					 		<option name="6">6</option>
					 		<option name="7">7</option>
					 		<option name="8">8</option>
					 		<option name="9">9</option>
					 		<option name="10">10</option>
					 	</select>
					 	<input type="hidden" name="code" value="4">
					 	<input type="hidden" name="id_chamado" value="<?php echo $id ;?>">
                        <input type="hidden" name = "status" = value ="1">
					 	<div class="item">
						    <input class = "button_inserir" type="submit" value="Adicionar Ítens">
						</div>
				 	</form>
				</div>
			</div>
	      </div>
	      <footer class="w3-container w3-teal">
	        <p>Fechamento de Chamados</p>
	      </footer>
	    </div>
	  </div>
	</div>
<!-- FIM DO MODAL-->


		
	<body>
<!-- INICIO DO MODAL Remover item-->
	<div class="w3-container">
	   <div class="botao_r_produto"><button onclick="document.getElementById('id02').style.display='block'" class="button2">Remover </button></div>
	  <div id="id02" class="w3-modal">
	    <div class="w3-modal-content w3-animate-top w3-card-4">
	     
	      <header class="w3-container w3-teal"> 
	      	<!--botao fechar modal-->
	        <span onclick="document.getElementById('id02').style.display='none'" 
	        class="w3-button w3-display-topright">&times;</span>
	        <h4>Remover Itens do chamado</h4>
	      </header>

	      <div class="w3-container1">
                <div class ="estoque">
        <!--remover ítens no chamado<br>-->
                    <div class="produto">
                        <div class="dados">
                                Produto 
                        </div>
                        <form action="../persistence/crud.php" method="get">
                            <select name="id_produto">
                                    <?php foreach ($var_editar  as $prod) { ?>
                                            <option value = "<?php echo $prod['cod_id_produto'];?>">
                                                    <?php echo $prod['descricao'];?>
                                            </option>
                                    <?php }?>
                            </select>
                            <input type="hidden" name="code" value="5">
                            <input type="hidden" name="id_chamado" value="<?php echo $id ;?>">
                            <input class ="button_remover" type="submit" value="Remover Ítens">
                        </form>
                    </div>
			    </div>
	      </div>

	      <footer class="w3-container w3-teal">
	        <p>Fechamento de Chamados</p>
	      </footer>

	    </div>
	  </div>
	</div>
<!-- FIM DO MODAL-->
</div>


<script>
function contarCaracteres() {
    var textarea = document.getElementById('meuTextarea');
    var contador = document.getElementById('contador');
    contador.textContent = textarea.maxLength - textarea.value.length;
}
</script>
<script src="../js/app.js"></script>
<script src="../js/busca.js"></script>
<style>
	/* Estilo para o botão quando estiver desabilitado */
	button:disabled {
		opacity: 0.5; /* Deixa o botão com 50% de opacidade */
		cursor: not-allowed; /* Muda o cursor para indicar que está desabilitado */
    }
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
	/* .button_remover{
		/* padding:10px 15px;
		margin-left: 30px;
		background: #ff3333;
		color: #FFF;
		font-family: poppins;
                border-radius:10px; 
	} */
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
		/* padding:5px 10px; */
		width: 100px;
		height:0 auto;
		margin-left:10px;
		background-color: blueviolet; 
		/* color: #FFF; */
        border-radius:10px;
	}
	.button2{
		margin-left:15px;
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
		font-family:Arial;
		font-size:18px;
		 font-weight: normal; /*Texto sem negrito */
		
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
		direction: column;
		/*float: right; */
		width: 96%;
		margin-left:  auto;
   		margin-right: auto ;
   		margin-bottom: 10px;
		padding: 5px;
		/* background-color: dodgerblue; */
		/*height: 90%;*/
	}
	.imagem{
		display: none;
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
	.input_avaliacao{
		width: 100%;
		height: 70px;
	}
	.input_solicitacao{
		width: 100%;
		height: 50px;
	}
	.input_solucao{
		width: 100%;
		height: 90px;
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
		/* .button_remover{
			/* padding:10px 15px;
			margin-left: 30px;
			background: #ff3333;
			color: #FFF;
			font-family: poppins;
			border-radius:10px; 
		} */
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
		.atua-tecnico{
			width: 48.5%;
			float: left;
			margin-left: 5px;
			border: solid 1px gray;
		}
		.div-imagem{
			display: inline-block;
			direction: column;
			float: right;
			width: 645px;
			margin-right: 20px; 
			padding: 5px;
			background-color: snow;
			border: solid 1px gray;
			height: 350px;
		}
		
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
		.pendencia{
			display: inline-block;
			width: 98.5%;
			background-color:white; 
			padding: 10px;
			margin:3px 4px;
				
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
		.button{
			padding:5px 10px;
			width: 120px; 
			background: blueviolet;
			color: #FFF;
			border-radius:10px;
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
			width: 100%;
		}
}
</style>