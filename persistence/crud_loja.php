<?php
  session_start();
   $user = $_SESSION['id_usuario']."USER ";
	require_once("../conexao/conexao.php");
  $codigo = $_GET['code'];
  date_default_timezone_set('America/Sao_Paulo');
    $dados = date('d/m/Y H:i:s');

 	if ($_GET['code']== 0 ) {//cria um chamado novo
           $logado = $_SESSION['usuario'];
           $id_loja = $_GET['id'];
           $id_imagem = $_GET['id_imagem'];
           $id_tecnico = $_GET['id_tecnico'];
           $solicitante = $_GET['solicitante'];
           $id_priore = $_GET['id_priore'];
           $date = date('Y-m-d H:i:s', strtotime($_GET['data']));
           $falha= $_GET['defeito_reclamado'];
           $status_chamado = $_GET['status_chamado'];
           $status = $_GET['status'];
           $atualiza = '0000-00-00 00:00';
           $fecha_chamado = '0000-00-00 00:0';
           $atendimento = $_GET['atendimento'];
        $data = [
             'user'=>$user,
             'criado'=>$logado,
             'loja'=>$id_loja,
             'id_imagem'=>$id_imagem,
             'tecnico'=>$id_tecnico,
             'solicitante'=>$solicitante,
             'id_priore'=>$id_priore,
             'data'=>$date,
             'data_atualizacao'=>$atualiza,
             'falha'=>$falha,
             'status_chamado'=>$status_chamado,
             'status'=>$status,
             'data_fechamento'=>$fecha_chamado
         ];
         $sql = "INSERT INTO ordem (cod_user,id_loja,cod_id_image,id_tecnico,criado,solicitante,id_prioridade,data_abertura_chamado,ultima_atualizacao,reclamado,id_status_chamado,status,data_fecha_chamado, atendimento)
             values(:user,:loja,:id_imagem,:tecnico,:criado,:solicitante,:id_priore,:data,:atualizacao,:falha,:status_chamado,:status,:data_fechamento,:atend)";
             $stmt = $pdo->prepare($sql);
             $stmt->bindParam(':user', $user);
             $stmt->bindParam(':criado', $logado);
             $stmt->bindParam(':id_imagem', $id_imagem);
             $stmt->bindParam( ':loja',$id_loja);
             $stmt->bindParam( ':tecnico',$id_tecnico);
             $stmt->bindParam( ':solicitante',$solicitante);
             $stmt->bindParam( ':id_priore',$id_priore);
             $stmt->bindParam( ':data',$date);
             $stmt->bindParam(':falha',$falha);
             $stmt->bindParam(':atualizacao',$atualiza);
             $stmt->bindParam( ':status_chamado',$status_chamado);
             $stmt->bindParam( ':status',$status);
             $stmt->bindParam(':data_fechamento', $fecha_chamado);
             $stmt->bindParam(':atend',$atendimento);
             $result = $stmt->Execute();

             //pega o ultima OS e envia para ser gerado a solucao do chamado
             $solucao = $pdo->prepare("select max(id) as id_ordem from ordem");
             $solucao->execute();
            
             foreach ($solucao as $row) {
               $ordem = $row['id_ordem'];
              }

             // echo $ordem;
             //cria ordem na tabela solução para os chamados
             $insert_solucao = $pdo->prepare("insert into solucao (cod_id_ordem)value ($ordem)");
             $insert_solucao->execute();

             header('Location: ../public/index_loja.php?');
            
     }elseif(($_GET['code']=='2')){ //fechamento de chamado 2

        if(empty($_GET['solucao'])){
             $id_chamado =$_GET['id_chamado'];
            $msg_close = "Aguarde o Suporte técnico concluir o chamado";
          header('Location: ../public/index_loja.php?mensagem=Aguarde o Suporte técnico concluir o chamado  '. $id_chamado = $_GET['id_chamado']);
          
    }else{

          $id_status_chamado = $_GET['status_chamado'];
          $id_chamado        =$_GET['id_chamado'];
          $id_tecnico        =$_GET['id_tecnico'];
          $data_fechamento   = date('Y-m-d H:i', strtotime( $_GET['data_fechamento'])) ;
          $defeito_reclamado =$_GET['defeito_reclamado'];
          $avaliacao         =$_GET['avaliacao'];
          $pendencia         =$_GET['pendencia'];
          //$solucao           = $dados." - ".$_GET['solucao'];
          $atendimento       =$_GET['cod_atend'];
          // $equipamento       =$_GET['equipamento'];
          
        $stmt = $pdo->prepare("UPDATE ordem SET id_status_chamado = :id_status_chamado,id_tecnico = :id_tecnico,data_fecha_chamado = :data_fecha,reclamado = :defeito_reclamado, avaliacao_tecnico =:avaliacao,pendencia = :pendencia,atendimento = :atendimento  WHERE id = :id_chamado");
        $stmt->execute(array(
                              
            ':id_status_chamado'=>$id_status_chamado,
            ':id_chamado'       =>$id_chamado,
            ':id_tecnico'       =>$id_tecnico,
            ':data_fecha'       =>$data_fechamento,
            ':defeito_reclamado'=>$defeito_reclamado,
            ':avaliacao'        =>$avaliacao,
            ':pendencia'        =>$pendencia,
            ':atendimento'      =>$atendimento,
            
      ));
           //atualiza a tabela de solucao dos chamados
           // $update_solucao = $pdo->prepare("update solucao set descricao = :solucao where cod_id_ordem = :id_chamado");
           // $update_solucao->bindvalue(':solucao',$solucao);
           // $update_solucao->bindvalue(':id_chamado',$id_chamado);
           // $update_solucao->execute();
            
 		  header('Location: ../public/index_loja.php?'); 
    }  
  }elseif($_GET['code']=='3'){ //atualização de chamado 3
     $id = $_GET['id_chamado'];
     $id_loja = $_GET['id_loja'];
     $chamado = $_GET['id_chamado'];
     $id_priore = $_GET['id_prioridade'];
     $status_chamado = $_GET['status_chamado'];
     $id_tecnico = $_GET['id_tecnico'];
     $defeito = $_GET['defeito_reclamado'];
     $atualizacao = date('Y-m-d H:i', strtotime( $_GET['atualizacao'])) ;
     $data_fechamento = '0000-00-00 00:00';
     $avaliacao_tecnico = $_GET['avaliacao'];
     $solucao = $_GET['solucao'];
     $status = $_GET['status_chamado']; 
     $pendencia = $_GET['pendencia'];
     $atendimento = $_GET['atendimento'];

    $stmt = $pdo->prepare("UPDATE ordem SET id_status_chamado = :id_status, id_tecnico = :id_tecnico,ultima_atualizacao =:data_atualizacao,avaliacao_tecnico = :avaliacao,status = :status,pendencia = :pendencia,reclamado = :reclamado,data_fecha_chamado =:data_fechamento, atendimento =:atend,id_loja = :id_loja, id_prioridade = :id_priore WHERE id = $id ");
      // $stmt->bindvalue(':id_chmado',$id);
      $stmt->bindvalue(':id_status' , $status_chamado);
      $stmt->bindvalue(':id_tecnico', $id_tecnico);
      $stmt->bindvalue(':data_atualizacao',$atualizacao);
      $stmt->bindvalue(':avaliacao', $avaliacao_tecnico);
      $stmt->bindvalue(':status' , $status);
      $stmt->bindvalue(':pendencia', $pendencia);
      $stmt->bindvalue(':reclamado', $defeito);
      $stmt->bindvalue(':data_fechamento',  $data_fechamento);
      $stmt->bindvalue(':atend', $atendimento);
      $stmt->bindvalue(':id_loja', $id_loja);
      $stmt->bindvalue(':id_priore', $id_priore);
      $stmt->execute();
              
    header('Location: ../public/index_loja.php?');
    
    //atualiza a tabela de solucao dos chamados
    $update_solucao = $pdo->prepare("update solucao set descricao = :solucao where cod_id_ordem = :id_chamado");
    $update_solucao->bindvalue(':solucao',$solucao);
    $update_solucao->bindvalue(':id_chamado',$chamado);
    $update_solucao->execute();

 	}elseif($_GET['code']=='7'){ //reabrir chamados 7
  		$id = $_GET['id_chamado'];

  	  date_default_timezone_set('America/Sao_Paulo');
  	  $hoje = date('d-m-Y');
        
        $chamado = $_GET['id_chamado'];
        $status_chamado = 7;//$_GET['status_chamado'];
      $id_priore= 3;
    // echo $data_fechamento = date('Y/m/d', strtotime($hoje));
      $atualizacao = date('Y-m-d', strtotime( $hoje));
     //echo $avaliacao_tecnico = $_GET['avaliacao']."</br>";
      $data_fechamento = '0000-00-00';
   //echo $solucao = $_GET['solucao']."</br>";
       //echo $status = $_GET['status_chamado']."</br>";
       //echo $pendencia = $_GET['pendencia'];
       $stmt = $pdo->prepare("UPDATE ordem SET id_status_chamado = :id_status,ultima_atualizacao = :data_atualizacao,id_prioridade = :priore,data_fecha_chamado =:fecha_chamado  WHERE id = :id_chamado");
                $stmt->execute(array(
                  ':id_chamado'	=>$chamado,
                  ':id_status'        =>$status_chamado,
                  ':priore'           =>$id_priore,
                  ':data_atualizacao'	=>$atualizacao,
                  ':fecha_chamado'	=>$data_fechamento
                  ));
      header('Location: ../public/index_loja.php?');
     }           
 		 