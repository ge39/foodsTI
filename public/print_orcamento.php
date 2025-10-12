<?php 
require('../fpdf/fpdf.php');
require_once('../conexao/conexao.php');

if (!empty($_GET['id'])) {
    $id = $_GET['id'];

    $var_select = $pdo->prepare("
        SELECT 
            A.id_chamado,
            B.tipo_equipa,
            B.descricao_equipa,
            B.fabricante_equipa,
            B.observacao_equipa,
            I.id_tecnico,
            I.id AS id_ordem,
            I.id_estoque,
            I.obs,
            I.reclamado,
            I.solicitante,
            A.descricao_chamado,
            D.cliente AS cliente,
            D.telefone,
            D.endereco,
            D.id AS id_cliente,
            H.nome,
            M.descricao AS solucao,
            I.pendencia,
            I.data_abertura_chamado,
            I.data_fecha_chamado,
            I.avaliacao_tecnico,
            I.em_edicao,
            J.prioridade,
            J.id AS id_priori,
            L.descricao,
            L.id_atendimento
        FROM 
            chamado_status A
            JOIN ordem I ON A.id_chamado = I.id_status_chamado
            JOIN tecnico H ON I.id_tecnico = H.id
            JOIN prioridade J ON I.id_prioridade = J.id
            JOIN atendimento L ON I.atendimento = L.id_atendimento
            JOIN solucao M ON I.id = M.cod_id_ordem
            JOIN cliente D ON D.id = I.id_cliente
            LEFT JOIN equipamento_cliente B ON B.cod_chamado = I.id
        WHERE 
            I.id = :id
        GROUP BY 
            I.id
        LIMIT 1
    ");
    $var_select->bindValue(":id", $id);
    $var_select->execute();

    if ($row = $var_select->fetch(PDO::FETCH_ASSOC)) {

        $pdf = new FPDF('P', 'mm', array(210, 325));
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetMargins(10, 10, 10);

        // Cabeçalho
        $pdf->Cell(180, 8, utf8_decode('JMF - Soluções em Tecnologia'), 0, 1, 'C');
        $pdf->Ln(0.5);
        $pdf->Cell(180, 8, utf8_decode('Whatsapp: 11975145360 - Email: jmfsoftware2017@gmail.com'), 0, 1, 'C');
        $pdf->Ln(1);

        // Orçamento
        $pdf->Cell(0, 10, utf8_decode('Orçamento Nº '. $row['id_ordem']), 1, 1, 'C');
        $pdf->Ln(1);

        // Informações do Cliente
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 7, utf8_decode('Nome: ' . $row['cliente']), 1);
        $pdf->MultiCell(0, 7, utf8_decode('Telefone: ' . $row['telefone']), 1);
        $pdf->MultiCell(0, 7, utf8_decode('End: ' . $row['endereco']), 1);
        $pdf->Ln(1);

        // Dados do Orçamento
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 10, utf8_decode('Dados do Orçamento'), 1, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
        $data_abertura = date('d/m/Y H:i:s', strtotime($row['data_abertura_chamado']));
        $data_fechamento = !empty($row['data_fecha_chamado']) ? date('d/m/Y H:i:s', strtotime($row['data_fecha_chamado'])) : '-';
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(85, 8, utf8_decode('Status: ' . $row['descricao_chamado']), 1);
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(50, 8, utf8_decode('Entrada: ' . $data_abertura), 1);
        $pdf->Cell(55, 8, utf8_decode('Concluído: ' . $data_fechamento), 1,1);
        $pdf->Cell(190, 8, utf8_decode('Solicitante: ' . $row['solicitante']), 1,1);
        $pdf->Cell(190, 8, utf8_decode('Solicitação do Cliente: ' . $row['reclamado']), 1,1);
        $pdf->Ln(1);

        // Seção de Equipamentos
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 10, utf8_decode('Equipamento'), 1, 1, 'C');
        $pdf->SetFont('Arial', '', 10);

        $equipamentos_select = $pdo->prepare("
            SELECT tipo_equipa, descricao_equipa, fabricante_equipa, observacao_equipa 
            FROM equipamento_cliente
            WHERE cod_chamado = :id
        ");
        $equipamentos_select->bindValue(":id", $id);
        $equipamentos_select->execute();

        $equip_row = $equipamentos_select->fetchAll(PDO::FETCH_ASSOC);
        if ($equip_row) {
            foreach ($equip_row as $equip) {
                $pdf->Cell(40, 8, utf8_decode('Tipo: ' . $equip['tipo_equipa']), 1); 
                $pdf->Cell(50, 8, utf8_decode('Fabricante: ' . $equip['fabricante_equipa']), 1); 
                $pdf->Cell(100, 8, utf8_decode('Modelo: ' . $equip['descricao_equipa']), 1,1); 
                $pdf->Ln(1);
            }
        } else {
            $pdf->Cell(0, 10, utf8_decode('Nenhum equipamento encontrado.'), 'LR', 1);
        }

        // Informações do Técnico
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 10, utf8_decode('Informações do Técnico'), 1, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(110, 8, utf8_decode('Técnico: ' . $row['nome']), 1);
        $pdf->Cell(80, 8, utf8_decode('Prioridade: ' . $row['prioridade']), 1,1);
        $pdf->Ln(1);

        // Avaliação
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->MultiCell(0, 8, utf8_decode('Avaliação'), 'LR', 'C');
        $pdf->SetFont('Arial', '', 8);
        $pdf->MultiCell(0, 8, utf8_decode('Avaliação: ' . $row['avaliacao_tecnico']), 1);
        $pdf->Ln(1);

        // Observação
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->MultiCell(0, 8, utf8_decode('Observação'), 'LR', 'C');
        $pdf->SetFont('Arial', '', 8);
        $observacao = utf8_decode('Observação: ' . $row['observacao_equipa']);
        $pdf->MultiCell(0, 8, $observacao, 1);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Ln(1);

        // Solução
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 8, utf8_decode('Solução'), 1, 1, 'C');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Ln(1);
        $solucao = utf8_decode('Solução: ' . $row['solucao']);
        $pdf->MultiCell(0, 8, $solucao, 'LR',1);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(190, 8, utf8_decode('Status: ' . $row['pendencia']), 1,1);

        // Rodapé
        $pdf->Cell(0, 0, '', 'T', 1);
        $pdf->Ln(2);
        $pdf->SetY(13);
        $pdf->SetFont('Arial', 'I', 8);
        $pdf->Cell(0, 10, utf8_decode('Rua Benedito Farias Marques Filho, 1361 - Pq. Maria Helena - Suzano SP - Cep 08683-000'), 0, 0, 'C');

        // Salva em arquivo temporário
        $nome_arquivo = 'Orcamento_' . $id . '.pdf';
        $caminho = __DIR__ . "/temp_pdfs/" . $nome_arquivo;

        if (!is_dir(__DIR__ . "/temp_pdfs")) {
            mkdir(__DIR__ . "/temp_pdfs", 0777, true);
        }

        $pdf->Output('F', $caminho);

        // Redireciona para ver_pdf.php para baixar/imprimir
        header("Location: ver_pdf.php?file=" . urlencode($nome_arquivo));
        exit;
    }
}
?>
