<?php
session_start();
// echo "<pre>";
// var_dump($_POST);
// echo "<br>";
// var_dump($_SESSION);
// exit();



session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php?process=false");
    exit();
}

use Mike42\Escpos\Printer;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

require __DIR__ . '/ticket/autoload.php';

    $nombre_impresora = "POS-58";

    $connector = new WindowsPrintConnector($nombre_impresora);
    $printer = new Printer($connector);

    $printer->setJustification(Printer::JUSTIFY_CENTER);

    $printer->text("AUTORIZACAO\n");
    $printer->text("--------------------------------\n");

    $printer->text("Aluno:\n");
    $printer->text($_POST['aluno']."\n\n");

    include "conexao.php";
    $id_curso = $_POST['curso'];
    $select_curso = mysqli_query($conn,"SELECT nome_curso FROM cursos WHERE id_curso = $id_curso");
    $result_curso = mysqli_fetch_assoc($select_curso);
    $nome_curso = $result_curso['nome_curso'];

    $printer->text("Curso:\n");
    $printer->text($nome_curso."\n\n");

    $id_serie = $_POST['serie'];
    $select_serie = mysqli_query($conn,"SELECT nome_serie FROM series WHERE id_serie = $id_serie");
    $result_serie = mysqli_fetch_assoc($select_serie);
    $nome_serie = $result_serie['nome_serie'];

    $printer->text("Serie:\n");
    $printer->text($nome_serie."\n\n");


    $printer->text("Tipo:\n");
    $printer->text($_POST['tipo_autorizacao']."\n\n");

switch ($_POST['tipo_autorizacao']) {

    case 'atraso_entrada':

        $printer->text("Horario de Entrada:\n");
        $printer->text($_POST['horario_entrada']."\n\n");

        break;

    case 'saida':

        $printer->text("Horario de Saida:\n");
        $printer->text($_POST['horario_saida']."\n\n");

        break;

    case 'saida_com_retorno':

        $printer->text("Horario de Saida:\n");
        $printer->text($_POST['horario_saida']."\n\n");

        $printer->text("Horario de Retorno:\n");
        $printer->text($_POST['horario_retorno']."\n\n");

        break;

    case 'saida_almoco':

        $printer->text("Saida para Almoco:\n");
        $printer->text($_POST['saida_almoco']."\n\n");

        break;

    case 'projetos_interdisciplinares':

        $printer->text("Horario do Projeto:\n");
        $printer->text($_POST['projetos_interdisciplinares']."\n\n");

        break;
}

    $printer->text("Observacao:\n");
    $printer->text($_POST['obs']."\n\n");

    $printer->text("--------------------------------\n\n");

    $printer->text("Data de Emissao:\n");
    $printer->text(date("d/m/Y H:i")."\n\n");

    $printer->text("\n\n");
    $printer->text("EEEP Jaime Alencar");

    $printer->feed(3);
    $printer->cut();
    $printer->pulse();
    
    $printer->close();


$id_aluno = $_POST['id'] ?? null;

include "conexao.php";

$id_usuario = $_SESSION['id_usuario'] ?? null;
$data_emissao = date("Y-m-d H:i:s");

$tipo = $_POST['tipo_autorizacao'];
$observacao = !empty($_POST['obs']) ? $_POST['obs'] : "Sem observação.";

$entrada = empty($_POST['horario_entrada']) ? $_POST['horario_retorno'] : $_POST['horario_entrada'];

$saida = empty($_POST['horario_saida']) ? $_POST['projetos_interdisciplinares'] : $_POST['horario_saida'] ;

$saida = empty($saida) ? $_POST['saida_almoco'] : $saida;

$insert_autorizacao = mysqli_query($conn, "INSERT INTO autorizacoes (id_aluno, id_usuario, tipo, observacao, entrada, saida, data_emissao) VALUES ('$id_aluno', '$id_usuario', '$tipo', '$observacao', '$entrada', '$saida', '$data_emissao')");

if (!$insert_autorizacao) {
    header("Location: dashboard.php?lista=alunos&process=false");
    exit();

} else {
    // Atualiza o numero de autorizações do aluno
    $update_aluno = mysqli_query($conn, "UPDATE alunos SET num_autorizacoes = num_autorizacoes + 1 WHERE id_aluno = '$id_aluno'");      

    if (!$update_aluno) {
        header("Location: dashboard.php?lista=alunos&process=false");
        exit();

    } else {
        
    

    header("Location: dashboard.php?lista=alunos&process=true");

    }
}

