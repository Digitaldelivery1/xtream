<?php
    function cors() {
        if (isset($_SERVER['HTTP_ORIGIN'])) {
            header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
            header('Access-Control-Allow-Credentials: true');
            header('Access-Control-Max-Age: 86400');    // cache for 1 day
        }
        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD']))
                header("Access-Control-Allow-Methods: GET, POST, OPTIONS");         
            if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']))
                header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");

            exit(0);
        }
    }
    cors();
    require_once("controles/links.php");
    if (isset($_GET['acesso']) && isset($_GET['usuario'])) {
        $acesso = $_GET['acesso'];
        $usuario = $_GET['usuario'];
        if ($usuario !== "") {
            if ($data = buscarLink($usuario, $acesso)) {
                $usuario = buscarUsuario($usuario);
                $nome = $data['nome_link'];
                $date = date('d/m/Y H:i:s');
                $ip = $_SERVER['REMOTE_ADDR'];
                $logo = $data['logo'];
                $iduser = $usuario['id_usuario'];
                
                $result = "INSERT INTO logs(id_usuario, nome, logo, ip, data) VALUES ('$iduser','$nome','$logo','$ip','$date')";
                $logs = mysqli_query($conexao, $result);
                
                header("Location: ".$data['link_link']."");
            } else {
                header('HTTP/1.0 404 Not Found');
            }
        } else {
            header('HTTP/1.0 404 Not Found');
        }
    } else {
        header('HTTP/1.0 404 Not Found');
    }
?>