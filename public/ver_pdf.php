<?php
require_once('../template/main_template.php');

if (!empty($_GET['file'])) {
    $file = basename($_GET['file']); // evita path traversal
    $path = __DIR__ . "/temp_pdfs/" . $file;

    if (file_exists($path)) {
        $url_pdf = "temp_pdfs/" . $file;
    } else {
        die("Arquivo não encontrado.");
    }
} else {
    die("Nenhum arquivo informado.");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Orçamento</title>
  <style>
    body { margin:0; }
    embed { width:100%; height:100vh; }
  </style>
</head>
<body>
  <embed src="<?php echo htmlspecialchars($url_pdf); ?>" type="application/pdf">

  <script>
    setTimeout(() => {
      window.print();
    }, 1500); // espera 1,5s antes de abrir a impressão
  </script>
</body>
</html>
