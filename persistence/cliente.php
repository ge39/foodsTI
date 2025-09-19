<?php
require_once('../conexao/conexao.php');

	//seleciona os tecnicos
	$var_clie = $pdo->prepare("select id,cliente,endereco, telefone,status from cliente");
	$var_clie->execute();


	//carrega os funcionarios pelo id
	if(!empty($_GET['code'])){

		if($_GET['code'] == 1){
			 $id_clie = $_GET['id'];
			 $_GET['code'];

			$sql_clie = $pdo->prepare("Select id,cliente,telefone,endereco from cliente where id = :id");
			$sql_clie->bindvalue(":id", $id_clie);
			$sql_clie->execute();

		}elseif ($_GET['code'] == 3) {
			$id = $_GET['id'];			
			$nome = $_GET['nome'];
			$tel = $_GET['telefone'];
			$end = $_GET['endereco'];
			
			$sql_up = $pdo->prepare("update cliente set nome =:nome,telefone=:tel,endereco =:end where id=:id");
			$sql_up->bindvalue(":id",$id);
			$sql_up->bindvalue(":nome",$nome);
			$sql_up->bindvalue(":tel",$tel);
			$sql_up->bindvalue(":end",$end);
			$sql_up->execute();
			header("location:../adm/cliente.php?mensagem=Salvo com Sucesso");
		}

	}

