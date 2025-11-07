<?php
$conexao = mysqli_connect('localhost', 'root', 'usbw', 'connect+');

if (!$conexao)
    echo "Erro na conexão com o Banco de Dados";
$conexao->set_charset('utf8mb4');
?>