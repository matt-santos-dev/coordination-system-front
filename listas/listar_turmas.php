<?php
include __DIR__ . '/../conexao.php';

$cursos = mysqli_query($conn, "SELECT id_curso, nome_curso FROM cursos ORDER BY nome_curso");
$series = mysqli_query($conn, "SELECT id_serie, nome_serie FROM series ORDER BY nome_serie");

$turmas = mysqli_query($conn, "SELECT t.id_turma, t.id_curso, t.id_serie, c.nome_curso, s.nome_serie, COUNT(a.id_aluno) AS total_alunos
    FROM turmas t
    LEFT JOIN cursos c ON t.id_curso = c.id_curso
    LEFT JOIN series s ON t.id_serie = s.id_serie
    LEFT JOIN alunos a ON a.id_turma = t.id_turma
    GROUP BY t.id_turma, t.id_curso, t.id_serie, c.nome_curso, s.nome_serie
    ORDER BY s.nome_serie, c.nome_curso");
?>

<div class="container py-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="h4">Cadastro e edição de Turmas</h2>
            <p class="text-secondary mb-0">Liste todas as turmas do sistema e edite as informações de curso e série.</p>
        </div>

        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#turmaModal" data-action="criar">
            <i class="bi bi-plus-lg"></i> Nova Turma
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Turma</th>
                            <th>Curso</th>
                            <th>Série</th>
                            <th>Alunos</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $countTurmas = 1;
                        if ($turmas && mysqli_num_rows($turmas) > 0) : ?>
                            <?php while ($turma = mysqli_fetch_assoc($turmas)) : ?>
                                <tr>
                                    <td>#<?= $countTurmas ?></td>
                                    <td><?= htmlspecialchars($turma['nome_curso'] ?? '—') ?></td>
                                    <td><?= htmlspecialchars($turma['nome_serie'] ?? '—') ?></td>
                                    <td><?= number_format($turma['total_alunos'], 0, ',', '.') ?></td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#turmaModal"
                                                data-action="editar"
                                                data-id="<?= $turma['id_turma'] ?>"
                                                data-curso-id="<?= $turma['id_curso'] ?? '' ?>"
                                                data-serie-id="<?= $turma['id_serie'] ?? '' ?>"
                                                data-curso="<?= $turma['nome_curso'] ?? '' ?>"
                                                data-serie="<?= $turma['nome_serie'] ?? '' ?>">
                                                <i class="bi bi-pencil-square"></i> Editar
                                            </button>

                                            <!-- Botão Alterado: Focado em Limpar a turma (Remover Alunos) -->
                                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirmLimparTurmaModal"
                                                data-id="<?= $turma['id_turma'] ?>"
                                                data-curso="<?= htmlspecialchars($turma['nome_curso'] ?? '') ?>"
                                                data-serie="<?= htmlspecialchars($turma['nome_serie'] ?? '') ?>"
                                                data-alunos="<?= $turma['total_alunos'] ?>">
                                                <i class="bi bi-person-x"></i> Limpar Turma
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php $countTurmas++; endwhile; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="5" class="text-center py-4">Nenhuma turma cadastrada ainda.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Principal (Criar/Editar) -->
<div class="modal fade" id="turmaModal" tabindex="-1" aria-labelledby="turmaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="turma.php">
                <div class="modal-header">
                    <h5 class="modal-title" id="turmaModalLabel">Nova Turma</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="acao" id="turmaAction" value="criar">
                    <input type="hidden" name="id_turma" id="turmaId" value="">

                    <div class="mb-3">
                        <label for="cursoTurma" class="form-label">Curso</label>
                        <select id="cursoTurma" name="id_curso" class="form-select" required>
                            <option value="">Selecione um curso</option>
                            <?php
                            mysqli_data_seek($cursos, 0);
                            while ($curso = mysqli_fetch_assoc($cursos)) :
                            ?>
                                <option value="<?= $curso['id_curso'] ?>"><?= htmlspecialchars($curso['nome_curso']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="serieTurma" class="form-label">Série</label>
                        <select id="serieTurma" name="id_serie" class="form-select" required>
                            <option value="">Selecione uma série</option>
                            <?php
                            mysqli_data_seek($series, 0);
                            while ($serie = mysqli_fetch_assoc($series)) :
                            ?>
                                <option value="<?= $serie['id_serie'] ?>"><?= htmlspecialchars($serie['nome_serie']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success" id="turmaSubmitButton">Salvar Turma</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- NOVO: Modal para Limpar Alunos da Turma (Estilo Sóbrio do Sistema) -->
<div class="modal fade" id="confirmLimparTurmaModal" tabindex="-1" aria-labelledby="limparTurmaLabel" aria-hidden="true">
    <div class="modal-dialog mt-5">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="limparTurmaLabel">Esvaziar Turma</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="turma.php">
                <div class="modal-body">
                    <!-- Envia a ação específica para o PHP -->
                    <input type="hidden" name="acao" value="limpar_alunos">
                    <input type="hidden" id="limparTurmaId" name="id_turma" required>

                    <p class="mb-2">Deseja realmente remover <strong>todos os alunos</strong> vinculados à turma <span id="nomeTurmaAviso" class="fw-bold"></span>?</p>

                    <div id="avisoContagemAlunos" class="alert alert-warning py-2 px-3 mb-0 d-none">
                        <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>
                        Esta ação irá excluir permanentemente <span id="qtdAlunosLimpar" class="fw-bold">0</span> aluno(s). A estrutura da turma não será afetada.
                    </div>
                </div>
                <div class="modal-footer">
                    <!-- Botão de fechar discreto com fundo apagado e borda pedido anteriormente -->
                    <button type="button" class="btn bg-light border text-secondary fw-medium" data-bs-dismiss="modal">Não</button>
                    <button type="submit" class="btn btn-danger">Confirmar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Gerenciador do Modal de Criar/Editar (Mantido)
    const turmaModal = document.getElementById('turmaModal');
    if (turmaModal) {
        turmaModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const action = button.getAttribute('data-action');
            const modalTitle = turmaModal.querySelector('.modal-title');
            const turmaAction = document.getElementById('turmaAction');
            const turmaId = document.getElementById('turmaId');
            const cursoTurma = document.getElementById('cursoTurma');
            const serieTurma = document.getElementById('serieTurma');
            const submitButton = document.getElementById('turmaSubmitButton');

            if (action === 'editar') {
                modalTitle.textContent = 'Editar Turma';
                turmaAction.value = 'editar';
                turmaId.value = button.getAttribute('data-id');
                const cursoId = button.getAttribute('data-curso-id');
                const serieId = button.getAttribute('data-serie-id');
                if (cursoId) { cursoTurma.value = cursoId; }
                if (serieId) { serieTurma.value = serieId; }
                submitButton.textContent = 'Salvar Alterações';
            } else {
                modalTitle.textContent = 'Nova Turma';
                turmaAction.value = 'criar';
                turmaId.value = '';
                cursoTurma.value = '';
                serieTurma.value = '';
                submitButton.textContent = 'Cadastrar Turma';
            }
        });
    }

    // CORRIGIDO: Gerenciador do Modal de Limpeza de Alunos
    const confirmLimparTurmaModal = document.getElementById('confirmLimparTurmaModal');
    if (confirmLimparTurmaModal) {
        confirmLimparTurmaModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const idTurma = button.getAttribute('data-id');
            const nomeCurso = button.getAttribute('data-curso');
            const nomeSerie = button.getAttribute('data-serie');
            const totalAlunos = parseInt(button.getAttribute('data-alunos') || '0', 10);
            
            // CORREÇÃO AQUI: Agora busca o ID correto do input do modal ('limparTurmaId')
            document.getElementById('limparTurmaId').value = idTurma;
            
            // Atualiza o texto do nome da turma usando concatenação tradicional para evitar erros
            document.getElementById('nomeTurmaAviso').textContent = nomeCurso + ' - ' + nomeSerie;
            
            const avisoContagemAlunos = document.getElementById('avisoContagemAlunos');
            const qtdAlunosLimpar = document.getElementById('qtdAlunosLimpar');
            
            if (totalAlunos > 0) {
                qtdAlunosLimpar.textContent = totalAlunos;
                avisoContagemAlunos.classList.remove('d-none');
            } else {
                avisoContagemAlunos.classList.add('d-none');
            }
        });
    }
</script>
