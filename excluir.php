<?php

// var_dump($_GET);
// var_dump($_POST);
// exit();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
     header("Location: dashboard.php?process=false");
     exit();
}

$excluir = $_GET['excluir'];
$aluno = $_POST['id'];

include 'conexao.php';

     switch ($excluir) {
          case 'autorizacao':
               $id_autorizacao = $_POST['id'];
               $id_aluno = $_POST['id_aluno'];

               $delete_autorizacao = mysqli_query($conn, "DELETE FROM autorizacoes WHERE id = $id_autorizacao");

               $update_num = mysqli_query($conn, "UPDATE alunos SET num_autorizacoes = num_autorizacoes - 1 WHERE id_aluno = $id_aluno");
               
               if (!$delete_autorizacao) {
                    header("Location: dashboard.php?lista=autorizacoes&process=false");
                    exit();

               } else {
                    header("Location: dashboard.php?lista=autorizacoes&process=true");
                    exit();
               }

          case 'aluno':
               
               $id_aluno = $_POST['id'];

               try {
                    $delete_aluno = mysqli_query($conn, "DELETE FROM alunos WHERE id_aluno = $id_aluno");
               } catch (Throwable $e) {
                    header("Location: dashboard.php?lista=alunos&process=false");
                    exit();
               }
                    
                    if (!$delete_aluno) {
                         header("Location: dashboard.php?lista=alunos&process=false");
                         exit();

                    } else {
                         header("Location: dashboard.php?lista=alunos&process=true");
                         exit();
                    }
               

      }



?>