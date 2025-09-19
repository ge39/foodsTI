<?php
require_once("../conexao/conexao.php");
session_start();

if(isset($_POST['enviar-formulario'])):
    $formatos_permitidos = array('png','jpg','jpeg','gif');
    $extensao = pathinfo($_FILES['arquivo']['name'],PATHINFO_EXTENSION);
        // var_dump($extensao);
        if(in_array($extensao,$formatos_permitidos)):
            $pasta = "../imagens/";
            $temporario = $_FILES['arquivo']['tmp_name'];
             // var_dump($temporario);
            $novo_nome = uniqid().".$extensao";
             // var_dump($novo_nome);

                if(move_uploaded_file($temporario, $pasta.$novo_nome)):
                    $msg = "<p style='color:green;margin-left:10px'>Upload da imagem realizado com sucesso</p>";
                else: 
                    $msg = "<p style='color:red;margin-left:10px'>Erro, nao foi possivel salvar a imagem</p>";; 
                endif;
        else:
            $msg = "<p style='color:orange;margin-left:10px'>Formato Invalido</p>";
        endif;
        //Inserir no BD

        $insert_msg=$pdo->prepare("insert into imagens(imagem)value(:imagem)");
        $insert_msg->bindParam(':imagem', $novo_nome);

        //Verificar se os dados foram inseridos com sucesso
        if ($insert_msg->execute()) {
            //Recuperar último ID inserido no banco de dados
            $ultimo_id = $pdo->lastInsertId();
            $_SESSION['ultimo_id'] = $ultimo_id;
        }
        $_SESSION['mensagem'] =  $msg;
            header("Location: ../public/abertura_loja.php");
endif;
// session_start();
// include_once '../conexao/conexao.php';
// //Verificar se o usuário clicou no botão, clicou no botão acessa o IF e tenta cadastrar, caso contrario acessa o ELSE
// $SendCadImg = filter_input(INPUT_POST, 'SendCadImg', FILTER_SANITIZE_STRING);
// if ($SendCadImg) {
//     //Receber os dados do formulário
//     $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
//     $nome_imagem = $_FILES['imagem']['name'];
//     //var_dump($_FILES['imagem']);
//     //Inserir no BD
//     $result_img = "INSERT INTO imagens (nome, imagem) VALUES (:nome, :imagem)";
//     $insert_msg = $pdo->prepare($result_img);
//     $insert_msg->bindParam(':nome', $nome);
//     $insert_msg->bindParam(':imagem', $nome_imagem);

//     //Verificar se os dados foram inseridos com sucesso
//     if ($insert_msg->execute()) {
//         //Recuperar último ID inserido no banco de dados
//         $ultimo_id = $pdo->lastInsertId();
//         $_SESSION['ultimo_id'] = $ultimo_id;
//         //Diretório onde o arquivo vai ser salvo
//         $diretorio = 'imagens/' . $ultimo_id.'/';

//         //Criar a pasta de foto 
//         mkdir($diretorio, 0755);
        
//         if(move_uploaded_file($_FILES['imagem']['tmp_name'], $diretorio.$nome_imagem)){
//             $_SESSION['msg'] = "<p style='color:green;'>Dados salvo com sucesso e upload da imagem realizado com sucesso</p>";
//             header("Location: ../public/abertura_loja.php");
//         }else{
//             $_SESSION['msg'] = "<p><span style='color:green;'>Dados salvo com sucesso. </span><span style='color:red;'>Erro ao realizar o upload da imagem</span></p>";
//             header("Location:../public/abertura_loja.php");
//         }        
//     } else {
//         $_SESSION['msg'] = "<p style='color:red;'>Erro ao salvar os dados</p>";
//         header("Location: ../public/abertura_loja.php");
//     }
// } else {
//     $_SESSION['msg'] = "<p style='color:red;'>Erro ao salvar os dados</p>";
//     header("Location: ../public/abertura_loja.php");
// }