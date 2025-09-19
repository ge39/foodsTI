<?php
   //seleciona o ultimo id da ordem de serviço
   //pega o ultima OS e envia para ser gerado a solucao do chamado
   $last_os = $pdo->prepare("select max(id) as id_ordem from ordem");
   $last_os->execute();

   try {
      // Preparar a consulta para pegar o maior id da tabela ordem
      $query = $pdo->prepare("SELECT MAX(id) AS id_ordem FROM ordem");
      
      // Executar a consulta
      $query->execute();
      
      // Obter o resultado como um array associativo
      $result = $query->fetch(PDO::FETCH_ASSOC);
      
      // Acessar o valor da maior ordem
       $last_order_id = $result['id_ordem'] ?? null;
  
      if ($last_order_id) {
          echo "Última Ordem de Serviço ID: " . $last_order_id;
      } else {
          echo "Nenhuma ordem de serviço encontrada.";
      }
  
  } catch (PDOException $e) {
      // Tratar erro da consulta
      echo "Erro ao buscar última ordem de serviço: " . $e->getMessage();
  }
  