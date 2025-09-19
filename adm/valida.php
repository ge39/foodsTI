<?php
session_start();
require_once('../template/adm_template.php');
require_once('../conexao/conexao.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['usuario'];
    $senha = $_POST['senha'];

    $sql = "SELECT id, nome, senha, status FROM tecnico WHERE nome = :nome LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':nome', $nome);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
	
    if ($usuario && $usuario['senha'] === sha1($senha)) {
        $_SESSION['id'] = $usuario['id'];
        $_SESSION['usuario'] = $usuario['nome'];
        $_SESSION['st'] = $usuario['status'];
        $_SESSION['msg'] = '';

         header("Location: ../public/index.php");
        // exit;
    } else {
        $_SESSION['msg'] = "Usuário ou senha incorretos";
    }
}

?>


<?php
if (!empty($_SESSION['msg'])) {
    echo "<p style='color:red'>" . $_SESSION['msg'] . "</p>";
    unset($_SESSION['msg']);
	// header('location: ../adm/login.php');
}
?>
