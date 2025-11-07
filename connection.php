<?php
$conexao = mysqli_connect('localhost', 'admin', 'P@ssw0rd', 'connect');

if (!$conexao)
    echo "Erro na conexão com o Banco de Dados";
$conexao->set_charset('utf8mb4');
?>
