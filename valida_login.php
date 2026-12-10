<?php
session_start();


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
     header("Location: login.php");
     $_SESSION['mensagem'] = "Usuário ou senha inválidos.";
     exit();
}

     include "conexao.php";

     $usuario = $_POST["usuario"];
     $senha = $_POST["senha"];

     $select_usuario = mysqli_query($conn, "SELECT * FROM usuarios WHERE login = '$usuario'");

     if (mysqli_num_rows($select_usuario) > 0) {

          $result_usuarios = mysqli_fetch_assoc($select_usuario);
          function getClientMac($client_ip) {
               // Se for localhost, captura o MAC da própria máquina usando getmac
               if ($client_ip === '127.0.0.1' || $client_ip === '::1') {
                    $output = shell_exec("getmac");
                    // Procura pelo padrão de formato MAC no Windows
                    if (preg_match('/([a-fA-F0-9]{2}[:\-]){5}[a-fA-F0-9]{2}/', $output, $matches)) {
                         return strtoupper(str_replace('-', ':', $matches[0]));
                    }
                    return 'MAC_NAO_ENCONTRADO';
               }

               // Código para outros computadores da rede local (Windows)
               $arp_output = shell_exec("arp -a " . escapeshellarg($client_ip));
               if (preg_match('/([a-fA-F0-9]{2}[:\-]){5}[a-fA-F0-9]{2}/', $arp_output, $matches)) {
                    return strtoupper(str_replace('-', ':', $matches[0]));
               }
               
               return null;
               }

               $ip_usuario = $_SERVER['REMOTE_ADDR'];
               $mac_usuario = getClientMac($ip_usuario);

               

          if (password_verify($senha, $result_usuarios['senha'])) {

               if ($result_usuarios['mac_adress'] !== $mac_usuario) {
                    $_SESSION['mensagem'] = "Endereço mac inválido!";
                    header("Location: login.php");
                    exit();

               }
               
               $_SESSION['usuario'] = $result_usuarios['login'];
               $_SESSION['id_usuario'] = $result_usuarios['id_usuario'];
               $_SESSION['acesso'] = true;
               $_SESSION['reg_acesso'] = true;

               header("Location: dashboard.php");

               exit();

          } else {

               $_SESSION['mensagem'] = "Usuário ou senha inválidos.";
               header("Location: login.php");
               exit();

          }
          

     } else {

          $_SESSION['mensagem'] = "Usuário ou senha inválidos.";
          header("Location: login.php");
          exit();

     }

