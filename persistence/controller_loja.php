<?php
date_default_timezone_set('America/Sao_Paulo');
	//calcula a data inferior a 3 dias da data atual
	  $data_atual1 = date('Y-m-d',strtotime('-2 days'));
	  $data_atual2 = date('Y-m-d',strtotime('-2 days'));
	  $data_atual = date('Y-m-d H:i');
      
   if (empty($_SESSION)) session_start();
   		// session_start();
   		$id_status = ($_SESSION['st']);
     	$id_user = $_SESSION['id_usuario'];
     	$user_loja = $_SESSION['user_loja']; //usuario que podem acessar mais de uma loja
     	
   	{

   		 $id_status = ($_SESSION['st']);
    	 $id_user = $_SESSION['id_usuario'];
    	 $user_loja = $_SESSION['user_loja']; //usuario que podem acessar mais de uma loja
     	
   }
	require_once('../conexao/conexao.php');
	
	//selecione as lojas
	$var_loja = $pdo->prepare("select A.id as id_loja, A.loja,A.cod_id_usuario,B.id_usuario, B.usuario  
		from loja A, usuario B where B.id_usuario = A.cod_id_usuario and A.cod_id_usuario in ($user_loja) order by loja asc");
	$var_loja->Execute();

    //fecha os chamados abertos pelo T.I. e nao fechados pelas lojas, automaticamente após 2 dias
	$close_chamado = $pdo->prepare("Update ordem set id_status_chamado = 5, data_fecha_chamado = '$data_atual' Where data_fecha_chamado 
    BETWEEN '$data_atual1 00:00:00' and  '$data_atual2 23:59:59' and id_status_chamado = 1");

	//seleciona todos os chamados, abertos 
	$var_select_all = $pdo->prepare("select B.nome,I.id,I.cod_user,I.reclamado,I.solicitante,I.id_status_chamado,I.id_tecnico,I.ultima_atualizacao,
    I.criado,I.data_abertura_chamado,I.atendimento,L.descricao, A.descricao_chamado as descr,D.cliente,D.regiao,H.usuario,J.prioridade 
	from 
		chamado_status A,
		cliente D,
		usuario H,
		ordem I,
		prioridade J, 
		atendimento L, 
		tecnico B 
	where I.id_tecnico = B.id and A.id_chamado = I.id_status_chamado and D.id = I.id_cliente  
     and I.id_tecnico = H.id_usuario and I.id_prioridade = J.id and I.atendimento = L.id_atendimento and I.id_status_chamado <> '5' 
	and  D.cod_id_usuario in ($user_loja) order by J.prioridade,I.atendimento, I.id desc");
	$var_select_all->execute();


 if(!empty($_GET['id'])){
	
 	$_GET['id'];
// 	//seleciona o chamado pelo numero id
 	$id = $_GET['id'];

 	$var_select = $pdo->prepare("select A.id_chamado,I.id_tecnico,I.id,I.id_estoque,I.reclamado,I.solicitante,A.descricao_chamado,D.loja,D.id as id_loja,H.nome,M.descricao as solucao,I.pendencia,I.data_abertura_chamado,I.avaliacao_tecnico,J.prioridade,J.id as id_priori, L.descricao,L.id_atendimento from chamado_status A, loja D, tecnico H, ordem I,prioridade J, atendimento L, solucao M
 	where I.id = M.cod_id_ordem and I.atendimento = L.id_atendimento and A.id_chamado = I.id_status_chamado 
 	and D.id = I.id_cliente and I.id_tecnico = H.id and I.id_prioridade = J.id	and I.id = :id and I.atendimento = L.id_atendimento");
	
 	$var_select->bindValue(":id", $id);
}
//seleciona todos os chamados encerrados
	$var_select_close = $pdo->prepare("select I.id,I.reclamado,I.solicitante,I.id_status_chamado,I.id_tecnico,I.data_fecha_chamado,I.criado,I.data_abertura_chamado,A.descricao_chamado as descr,D.loja,H.nome,J.prioridade  from chamado_status A, loja D,tecnico H, ordem I,prioridade J where  A.id_chamado  = I.id_status_chamado and D.id = I.id_loja and I.id_tecnico = H.id and I.id_prioridade = J.id and I.id_status_chamado = '5' and D.cod_id_usuario in($id_user) order by I.id desc");
	$var_select_close->execute();