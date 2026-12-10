<?php
// echo '<pre>';
// var_dump($_POST);
// exit();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php?lista=alunos&process=false");
    exit();
}

if (!isset($_GET['editar'])) {
    header("Location: dashboard.php?lista=alunos&process=false");
    exit();
}

$editar = $_GET['editar'];

include 'conexao.php';

switch ($editar) {
    case 'aluno':
        $id_aluno = isset($_POST['id']) ? intval($_POST['id']) : null;
        $nome = isset($_POST['nome']) ? mysqli_real_escape_string($conn, $_POST['nome']) : '';
        $matricula = isset($_POST['matricula']) ? mysqli_real_escape_string($conn, $_POST['matricula']) : '';
        $id_turma = isset($_POST['id_turma']) ? intval($_POST['id_turma']) : null;

        if (!$id_aluno || !$nome || !$matricula || !$id_turma) {
            header("Location: dashboard.php?lista=alunos&process=false");
            exit();
        }
        
        $query = "UPDATE alunos SET nome = '$nome', matricula = '$matricula', id_turma = $id_turma WHERE id_aluno = $id_aluno";

        try {
            $update_aluno = mysqli_query($conn, $query);
        } catch (Throwable $e) {
            header("Location: dashboard.php?lista=alunos&process=false");
            exit();
        }

        if ($update_aluno) {
            header("Location: dashboard.php?lista=alunos&process=true");
            exit();
        }
        break;

    case 'autorizacao':

    $id_autorizacao = isset($_POST['id']) ? intval($_POST['id']) : 0;

    $tipo = mysqli_real_escape_string(
        $conn,
        $_POST['tipo_autorizacao'] ?? ''
    );

    $obs = mysqli_real_escape_string(
        $conn,
        $_POST['obs'] ?? ''
    );

    $entrada = !empty($_POST['horario_entrada'])
        ? "'" . mysqli_real_escape_string($conn, $_POST['horario_entrada']) . "'"
        : "NULL";

    $saida = !empty($_POST['horario_saida'])
        ? "'" . mysqli_real_escape_string($conn, $_POST['horario_saida']) . "'"
        : "NULL";

    if ($id_autorizacao <= 0) {
        header("Location: dashboard.php?lista=autorizacoes&process=false");
        exit();
    }

    $sql = " UPDATE autorizacoes SET tipo = '$tipo', observacao = '$obs', entrada = $entrada,saida = $saida WHERE id = $id_autorizacao";

        try {
            $update_autorizacao = mysqli_query($conn, $sql);
        } catch (Throwable $e) {
            header("Location: dashboard.php?lista=autorizacoes&process=false");
            exit();
        }    

    if ($update_autorizacao) {
        header("Location: dashboard.php?lista=autorizacoes&process=true");
        exit();

    } else {
        header("Location: dashboard.php?lista=autorizacoes&process=false");
        exit();

    }
break;

    default:
        header("Location: dashboard.php?lista=alunos&process=false");
        exit();
}
