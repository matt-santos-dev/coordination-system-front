<?php
// =========================================================================
// 1. CONFIGURAÇÃO / CONEXÃO E CONSULTAS PHP (LÓGICA DO DASHBOARD)
// =========================================================================
if (!isset($conn)) {
    include "conexao.php";
}

$totalAlunos = 0;
$totalTurmas = 0;
$totalAutorizacoes = 0;
$turmasCounts = [];
$seriesCounts = [];
$autorizacaoCounts = [];

// Total geral de alunos
$result = mysqli_query($conn, "SELECT COUNT(*) AS total_alunos FROM alunos");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $totalAlunos = $row['total_alunos'] ?? 0;
}

// Total de turmas
$result = mysqli_query($conn, "SELECT COUNT(*) AS total_turmas FROM turmas");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $totalTurmas = $row['total_turmas'] ?? 0;
}

// Total de autorizações
$result = mysqli_query($conn, "SELECT COUNT(*) AS total_autorizacoes FROM autorizacoes");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $totalAutorizacoes = $row['total_autorizacoes'] ?? 0;
}

// Contagem de alunos por turma
$result = mysqli_query($conn, "SELECT t.id_turma, c.nome_curso, s.nome_serie, COUNT(a.id_aluno) AS total_alunos
    FROM turmas t
    LEFT JOIN cursos c ON t.id_curso = c.id_curso
    LEFT JOIN series s ON t.id_serie = s.id_serie
    LEFT JOIN alunos a ON a.id_turma = t.id_turma
    GROUP BY t.id_turma, c.nome_curso, s.nome_serie
    ORDER BY c.nome_curso, s.nome_serie");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $turmasCounts[] = $row;
    }
}

// Contagem de alunos por série
$result = mysqli_query($conn, "SELECT s.id_serie, s.nome_serie, COUNT(a.id_aluno) AS total_alunos
    FROM series s
    LEFT JOIN turmas t ON t.id_serie = s.id_serie
    LEFT JOIN alunos a ON a.id_turma = t.id_turma
    GROUP BY s.id_serie, s.nome_serie
    ORDER BY s.nome_serie");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $seriesCounts[] = $row;
    }
}

// Contagem de autorizações por tipo
$result = mysqli_query($conn, "SELECT tipo, COUNT(*) AS total FROM autorizacoes GROUP BY tipo ORDER BY total DESC");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $autorizacaoCounts[$row['tipo']] = $row['total'];
    }
}

$tipoLabels = [
    'atraso_entrada' => 'Atraso / Entrada',
    'saida' => 'Saída',
    'saida_com_retorno' => 'Saída com Retorno',
    'fardamento_incompleto' => 'Fardamento Incompleto',
    'saida_almoco' => 'Saída para Almoço',
    'projeto_interdiciplinares' => 'Projeto Interdisciplinar',
];

// Identidade visual ajustada para o Verde Institucional e Tons Neutros Sóbrios (Sem Azuis)
$tipoBadges = [
    'atraso_entrada' => 'bg-light text-secondary border',
    'saida' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
    'saida_com_retorno' => 'bg-light text-dark border',
    'fardamento_incompleto' => 'bg-danger-subtle text-danger border border-danger-subtle',
    'saida_almoco' => 'bg-success-subtle text-success border border-success-subtle',
    'retorno' => 'bg-light text-secondary border',
    'projeto_interdiciplinares' => 'bg-light text-dark border',
];
?>

<!-- =========================================================================
// 2. ESTILOS CUSTOMIZADOS ADAPTADOS E PADRONIZADOS
// ========================================================================= -->
<style>
.panel-card {
    border: none;
    border-radius: 1rem;
    background: #ffffff;
    box-shadow: 0 18px 30px rgba(15, 23, 42, 0.05);
    overflow: hidden;
}
.section-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 1rem;
}
.status-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    display: inline-block;
}
</style>
<div class="container py-3">
    
    <!-- Cabeçalho da Seção -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="h4 mb-1">Painel Geral</h2>
            <p class="text-secondary mb-0">Visão de matrículas e requisições do sistema.</p>
        </div>
    </div>

    <!-- Indicadores Superiores (Cards Informativos com Ícones em Verde) -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3 mb-4">
        <div class="col">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-secondary small fw-medium">Total de Alunos</span>
                        <h3 class="h2 fw-bold text-dark mb-0 mt-1"><?= number_format($totalAlunos, 0, ',', '.') ?></h3>
                    </div>
                    <div class="text-success fs-3"><i class="bi bi-people"></i></div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-secondary small fw-medium">Total de Turmas</span>
                        <h3 class="h2 fw-bold text-dark mb-0 mt-1"><?= number_format($totalTurmas, 0, ',', '.') ?></h3>
                    </div>
                    <div class="text-success fs-3"><i class="bi bi-journal-bookmark"></i></div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-secondary small fw-medium">Autorizações Emitidas</span>
                        <h3 class="h2 fw-bold text-dark mb-0 mt-1"><?= number_format($totalAutorizacoes, 0, ',', '.') ?></h3>
                    </div>
                    <div class="text-success fs-3"><i class="bi bi-hand-thumbs-up"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Seção de Tabelas Informativas de Proporção (Grid de 3 Colunas) -->
    <div class="row g-4">
        
        <!-- Tabela 1: Alunos por Turma -->
        <div class="col-12 col-xl-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 pt-3 pb-0 px-3">
                    <h3 class="h5 mb-0 text-dark fw-bold">Alunos por Turma</h3>
                </div>
                <div class="card-body p-0 mt-2">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="ps-3">Curso / Série</th>
                                    <th scope="col" class="text-end pe-3">Quantidade</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($turmasCounts)) : foreach ($turmasCounts as $turma) : ?>
                                    <tr>
                                        <td class="ps-3 text-secondary fw-medium small"><?= htmlspecialchars($turma['nome_curso'] . ' · ' . $turma['nome_serie']) ?></td>
                                        <td class="text-end pe-3 fw-bold text-dark"><?= number_format($turma['total_alunos'], 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; else : ?>
                                    <tr><td colspan="2" class="text-center py-4 text-secondary small">Nenhuma turma com alunos vinculados.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabela 2: Alunos por Série -->
        <div class="col-12 col-xl-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 pt-3 pb-0 px-3">
                    <h3 class="h5 mb-0 text-dark fw-bold">Alunos por Série</h3>
                </div>
                <div class="card-body p-0 mt-2">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="ps-3">Série</th>
                                    <th scope="col" class="text-end pe-3">Quantidade</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($seriesCounts)) : foreach ($seriesCounts as $serie) : ?>
                                    <tr>
                                        <td class="ps-3 text-secondary fw-medium small"><?= htmlspecialchars($serie['nome_serie']) ?></td>
                                        <td class="text-end pe-3 fw-bold text-dark"><?= number_format($serie['total_alunos'], 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; else : ?>
                                    <tr><td colspan="2" class="text-center py-4 text-secondary small">Nenhuma série cadastrada.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabela 3: Autorizações por Tipo -->
        <div class="col-12 col-xl-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 pt-3 pb-0 px-3">
                    <h3 class="h5 mb-0 text-dark fw-bold">Autorizações por Tipo</h3>
                </div>
                <div class="card-body p-0 mt-2">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="ps-3">Motivo / Categoria</th>
                                    <th scope="col" class="text-end pe-3">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($autorizacaoCounts)) : foreach ($tipoLabels as $tipo => $label) : $count = $autorizacaoCounts[$tipo] ?? 0; ?>
                                    <tr>
                                        <td class="ps-3">
                                            <!-- Badge retangular com as cores sóbrias e verde do sistema -->
                                            <span class="badge rounded-1 <?= $tipoBadges[$tipo] ?? 'bg-light text-dark' ?> px-2.5 py-1 fw-semibold small">
                                                <?= htmlspecialchars($label) ?>
                                            </span>
                                        </td>
                                        <td class="text-end pe-3 fw-bold text-dark"><?= number_format($count, 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; else : ?>
                                    <tr><td colspan="2" class="text-center py-4 te xt-secondary small">Nenhuma autorização registrada.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

