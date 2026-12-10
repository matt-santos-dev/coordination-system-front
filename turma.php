<?php
// echo "<pre>";
// var_dump($_POST);
// exit();

include "conexao.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php?lista=turmas&process=false');
    exit();
}

$acao = $_POST['acao'] ?? 'criar';
$id_turma = isset($_POST['id_turma']) ? intval($_POST['id_turma']) : null;

// =========================================================================
// AÇÃO: LIMPAR TODOS OS ALUNOS DA TURMA (Mantido idêntico)
// =========================================================================
if ($acao === 'limpar_alunos') {
    if (!$id_turma) {
        header('Location: dashboard.php?lista=turmas&process=false');
        exit();
    }

    try {
        mysqli_begin_transaction($conn);
        mysqli_query($conn, "DELETE FROM alunos WHERE id_turma = $id_turma");
        mysqli_commit($conn);
        header('Location: dashboard.php?lista=turmas&process=true');
        exit();
    } catch (mysqli_sql_exception $e) {
        mysqli_rollback($conn);
        header('Location: dashboard.php?lista=turmas&process=false');
        exit();
    }
}

// =========================================================================
// VALIDAÇÃO PARA AS AÇÕES DE CRIAR E EDITAR (EXIGEM CURSO E SÉRIE)
// =========================================================================
$id_curso = mysqli_real_escape_string($conn, $_POST['id_curso'] ?? '');
$id_serie = mysqli_real_escape_string($conn, $_POST['id_serie'] ?? '');

if (!$id_curso || !$id_serie) {
    header('Location: dashboard.php?lista=turmas&process=false');
    exit();
}

// =========================================================================
// AÇÃO: EDITAR TURMA (MIGRA OS ALUNOS, MAS MANTÉM A TURMA ORIGEM VIVA)
// =========================================================================
if ($acao === 'editar') {
    if (!$id_turma) {
        header('Location: dashboard.php?lista=turmas&process=false');
        exit();
    }

    try {
        mysqli_begin_transaction($conn);

        // 1. Verifica se JÁ EXISTE uma outra turma com esse mesmo curso e série
        $check_existe = mysqli_query($conn, "SELECT id_turma FROM turmas WHERE id_curso = '$id_curso' AND id_serie = '$id_serie' AND id_turma != $id_turma");
        
        if ($check_existe && mysqli_num_rows($check_existe) > 0) {
            // Caso exista, pegamos o ID dessa outra turma que já estava cadastrada
            $turma_existente = mysqli_fetch_assoc($check_existe);
            $id_turma_destino = $turma_existente['id_turma'];

            // 2. Move os alunos da turma atual para a turma que já existia
            mysqli_query($conn, "UPDATE alunos SET id_turma = $id_turma_destino WHERE id_turma = $id_turma");

            // CORREÇÃO: O comando 'DELETE FROM turmas' foi removido daqui!
            // A turma atual continuará existindo no banco de dados, apenas exibirá 0 alunos.

        } else {
            // Caso NÃO exista uma turma igual, faz o update padrão alterando o curso/série dela
            mysqli_query($conn, "UPDATE turmas SET id_curso = '$id_curso', id_serie = '$id_serie' WHERE id_turma = $id_turma");
        }

        mysqli_commit($conn);
        header('Location: dashboard.php?lista=turmas&process=true');
        exit();

    } catch (mysqli_sql_exception $e) {
        mysqli_rollback($conn);
        header('Location: dashboard.php?lista=turmas&process=false');
        exit();
    }
}

// =========================================================================
// AÇÃO: CRIAR NOVA TURMA (Mantido idêntico)
// =========================================================================
$select = mysqli_query($conn, "SELECT id_turma FROM turmas WHERE id_curso = '$id_curso' AND 'id_serie' = '$id_serie'");
if ($select && mysqli_num_rows($select) > 0) {
    header('Location: dashboard.php?lista=turmas&process=false');
    exit();
}

$insert = mysqli_query($conn, "INSERT INTO turmas (id_curso, id_serie) VALUES ('$id_curso', '$id_serie')");
if ($insert) {
    header('Location: dashboard.php?lista=turmas&process=true');
} else {
    header('Location: dashboard.php?lista=turmas&process=false');
}
