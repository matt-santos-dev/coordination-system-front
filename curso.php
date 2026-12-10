<?php
include "conexao.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php?lista=cursos&process=false');
    exit();
}

$acao = $_POST['acao'] ?? 'criar';
$id_curso = isset($_POST['id_curso']) ? intval($_POST['id_curso']) : null;
$nome_curso = mysqli_real_escape_string($conn, trim($_POST['nome_curso'] ?? ''));

if (!$nome_curso) {
    header('Location: dashboard.php?lista=cursos&process=false');
    exit();
}

if ($acao === 'editar') {
    if (!$id_curso) {
        header('Location: dashboard.php?lista=cursos&process=false');
        exit();
    }

    $update = mysqli_query($conn, "UPDATE cursos SET nome_curso = '$nome_curso' WHERE id_curso = $id_curso");
    if ($update) {
        header('Location: dashboard.php?lista=cursos&process=true');
    } else {
        header('Location: dashboard.php?lista=cursos&process=false');
    }
    exit();
}

$select = mysqli_query($conn, "SELECT id_curso FROM cursos WHERE nome_curso = '$nome_curso'");
if ($select && mysqli_num_rows($select) > 0) {
    header('Location: dashboard.php?lista=cursos&process=false');
    exit();
}

$insert = mysqli_query($conn, "INSERT INTO cursos (nome_curso) VALUES ('$nome_curso')");
if ($insert) {
    header('Location: dashboard.php?lista=cursos&process=true');
} else {
    header('Location: dashboard.php?lista=cursos&process=false');
}
