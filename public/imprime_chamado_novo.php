<?php 
require('../fpdf/fpdf.php');
require_once('../conexao/conexao.php');

if (!empty($_GET['id'])) {
    $id = $_GET['id'];

    // Seleciona o chamado pelo numero id
    $var_select = $pdo->prepare("
        SELECT 
            A.id_chamado, 
            B.tipo_equipa, 
            B.descricao_equipa, 
            B.fabricante_equipa, 
            B.observacao_equipa, 
            I.id_tecnico, 
            I.id, 
            I.id_estoque, 
            I.obs, 
            I.reclamado, 
            I.solicitante, 
            A.descricao_chamado, 
            D.telefone,
            D.endereco,
            D.cep,
            D.grupo,
            D.loja, 
            D.id AS id_loja, 
            H.nome, 
            M.descricao AS solucao, 
            I.pendencia, 
            I.data_abertura_chamado, 
            I.avaliacao_tecnico, 
            I.em_edicao, 
            J.prioridade, 
            J.id AS id_priori, 
            L.descricao, 
            L.id_atendimento 
        FROM ordem I
        JOIN chamado_status A ON A.id_chamado = I.id_status_chamado
        JOIN equipamento_loja B ON B.cod_chamado = I.id
        JOIN loja D ON D.id = I.id_loja
        JOIN tecnico H ON I.id_tecnico = H.id 
        JOIN prioridade J ON I.id_prioridade = J.id 
        JOIN atendimento L ON I.atendimento = L.id_atendimento
        JOIN solucao M ON I.id = M.cod_id_ordem
        WHERE I.id = :id
        GROUP BY I.id
    ");

    $var_select->bindValue(":id", $id);
    $var_select->execute();

    // Criação do PDF com tamanho A4 reduzido
    $pdf = new FPDF('P', 'mm', array(210, 297)); // Largura de 210mm e altura de 297mm
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetMargins(10, 10, 10); // Definindo margens

    // Cabeçalho
    $pdf->Cell(0, 10, utf8_decode('JMF - Soluções em Tecnologia'), 0, 1, 'C');
    $pdf->Cell(0, 10, utf8_decode('Whatsapp: 11975145360 - Email: jmfsoftware2017@gmail.com'), 0, 1, 'C');
    $pdf->Cell(0, 10, utf8_decode('Relatório de Chamado'), 0, 1, 'C');
    $pdf->Ln(1); // Espaçamento

    // Seção de Dados do Chamado
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(0, 10, utf8_decode('Dados do Chamado'), 1, 1, 'C'); // External border
    $pdf->SetFont('Arial', '', 10);
    
    if ($row = $var_select->fetch(PDO::FETCH_ASSOC)) {
        // External borders for each data point
        $pdf->MultiCell(0, 8, utf8_decode('ID Chamado: ' . $row['id']), 'LR'); // Altura ajustada
        $pdf->MultiCell(0, 8, utf8_decode('Descrição: ' . $row['descricao_chamado']), 'LR'); // Altura ajustada
        $pdf->MultiCell(0, 8, utf8_decode('Solicitante: ' . $row['solicitante']), 'LR'); // Altura ajustada
        $pdf->MultiCell(0, 8, utf8_decode('Data de Abertura: ' . $row['data_abertura_chamado']), 'LR'); // Altura ajustada
        $pdf->Ln(1); // Espaçamento reduzido
    } else {
        $pdf->Cell(0, 10, utf8_decode('Nenhum dado encontrado para este chamado.'), 'LR', 1);
    }
    $pdf->Cell(0, 0, '', 'T', 1); // Top border for the next section

    // Seção de Informações do loja
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(0, 10, utf8_decode('Informações do loja'), 1, 1, 'C'); // External border
    $pdf->SetFont('Arial', '', 10);
    
    if ($row) { // Certifica-se de que existem dados
        $pdf->MultiCell(0, 8, utf8_decode('Nome: ' . $row['loja']), 'LR'); // Nome da loja
        $pdf->MultiCell(0, 8, utf8_decode('Telefone: ' . $row['telefone']), 'LR'); // Telefone
        $pdf->MultiCell(0, 8, utf8_decode('Endereço: ' . $row['endereco']), 'LR'); // Endereço
        $pdf->MultiCell(0, 8, utf8_decode('CEP: ' . $row['cep']), 'LR'); // CEP
        $pdf->MultiCell(0, 8, utf8_decode('Grupo: ' . $row['grupo']), 'LR'); // Grupo
        $pdf->Ln(1); // Espaçamento reduzido
    }

    // Seção de Informações do Técnico
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(0, 10, utf8_decode('Informações do Técnico'), 1, 1, 'C'); // External border
    $pdf->SetFont('Arial', '', 10);
    
    if ($row) { // Certifica-se de que existem dados
        $pdf->MultiCell(0, 8, utf8_decode('Técnico: ' . $row['nome']), 'LR'); // Altura ajustada
        $pdf->MultiCell(0, 8, utf8_decode('Prioridade: ' . $row['prioridade']), 'LR'); // Altura ajustada
        $pdf->MultiCell(0, 8, utf8_decode('Pendência: ' . $row['pendencia']), 'LR'); // Altura ajustada
        $pdf->Ln(1); // Espaçamento reduzido
    }
    $pdf->Cell(0, 0, '', 'T', 1); // Top border for the next section

    // Seção de Solução
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(0, 10, utf8_decode('Solução'), 1, 1, 'C'); // External border
    $pdf->SetFont('Arial', '', 10);
    
    if ($row) { // Certifica-se de que existem dados
        $pdf->MultiCell(0, 8, utf8_decode('Solução: ' . $row['solucao']), 'LR'); // Altura ajustada
        $pdf->MultiCell(0, 8, utf8_decode('Observação: ' . $row['observacao_equipa']), 'LR'); // Altura ajustada
        $pdf->Ln(1); // Espaçamento reduzido
    }
    $pdf->Cell(0, 0, '', 'T', 1); // Top border for the next section

    // Seção de Equipamentos
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(0, 10, utf8_decode('Equipamentos'), 1, 1, 'C'); // External border
    $pdf->SetFont('Arial', '', 10);
    
    // Seleciona os equipamentos relacionados ao chamado
    $equipamentos_select = $pdo->prepare("
        SELECT 
            tipo_equipa, 
            descricao_equipa, 
            fabricante_equipa, 
            observacao_equipa 
        FROM equipamento_loja 
        WHERE cod_chamado = :id
    ");
    $equipamentos_select->bindValue(":id", $id);
    $equipamentos_select->execute();

    if ($equip_row = $equipamentos_select->fetchAll(PDO::FETCH_ASSOC)) {
        foreach ($equip_row as $equip) {
            $pdf->MultiCell(0, 8, utf8_decode('Tipo: ' . $equip['tipo_equipa']), 'LR');
            $pdf->MultiCell(0, 8, utf8_decode('Descrição: ' . $equip['descricao_equipa']), 'LR');
            $pdf->MultiCell(0, 8, utf8_decode('Fabricante: ' . $equip['fabricante_equipa']), 'LR');
            $pdf->MultiCell(0, 8, utf8_decode('Observação: ' . $equip['observacao_equipa']), 'LR');
            $pdf->Ln(1); // Espaçamento reduzido
        }
    } else {
        $pdf->Cell(0, 10, utf8_decode('Nenhum equipamento encontrado para este chamado.'), 'LR', 1);
    }
    $pdf->Cell(0, 0, '', 'T', 1); // Top border for o rodapé

    // Adiciona o rodapé
    $pdf->SetY(-30); // Define a posição Y para 30mm acima do final da página
    $pdf->Cell(0, 10, utf8_decode('Av. Benedito Farias Marques Filho, 1361 - PMH - Suzano - SP'), 0, 1, 'C');
    
    // Gera o PDF e exibe inline
    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="relatorio_chamado.pdf"');
    $pdf->Output('I', 'relatorio_chamado.pdf'); // 'I' para exibir inline
} else {
    echo "ID do chamado não fornecido.";
}
?>
