 <?php

  

   //busca o ultimo registro do banco

  $var_atual_id = $pdo->prepare("select max(id) as id_atual from ordem");
  $var_atual_id->execute();

  // faz a leitura após adicionar ultimo registro

 foreach($var_atual_id as $atual_id){

   $_SESSION['id-atual'] =  $atual_id['id_atual'];

 }