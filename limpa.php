<?php
session_start();
if($_GET['acesso'] == "limpa.tudo"){
    require_once("controles/conexao.php");
    global $conexao;
    $query = "DELETE FROM categoria;";
    mysqli_query($conexao, $query);

    $query = "DELETE FROM eventos;";
    mysqli_query($conexao, $query);
    
    $query = "DELETE FROM lidas;";
    mysqli_query($conexao, $query);
    
    $query = "DELETE FROM link;";
    mysqli_query($conexao, $query);
    
    $query = "DELETE FROM lista;";
    mysqli_query($conexao, $query);
    
    
    $query = "DELETE FROM lista_global_categoria;";
    mysqli_query($conexao, $query);
    
    $query = "DELETE FROM lista_usuario;";
    mysqli_query($conexao, $query);
    
    $query = "DELETE FROM logs;";
    mysqli_query($conexao, $query);
    
    $query = "DELETE FROM mensagens;";
    mysqli_query($conexao, $query);
    
    $query = "DELETE FROM usuario;";
    mysqli_query($conexao, $query);
    
    $query = "INSERT INTO `usuario` (`id_usuario`, `nome_usuario`, `senha_usuario`, `login_usuario`, `admin`, `estado_usuario`, `contato_usuario`, `acesso`) VALUES (1, 'admin', 'abed1846cf853495d747c4029a9f56aa', 'admin', 1, 1, '', 'bddf35069c88dcad8925f56ad43d8680');";
    mysqli_query($conexao, $query);
}
?>