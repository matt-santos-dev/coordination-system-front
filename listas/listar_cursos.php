<?php
include __DIR__ . '/../conexao.php';

$cursos = mysqli_query($conn, "SELECT id_curso, nome_curso FROM cursos ORDER BY nome_curso");
?>

<div class="container py-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="h4">Cadastro e edição de Cursos</h2>
            <p class="text-secondary mb-0">Adicione e altere os cursos disponíveis no sistema.</p>
        </div>

        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#cursoModal" data-action="criar">
            <i class="bi bi-plus-lg"></i> Novo Curso
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nome do Curso</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $contador_cursos = 1;
                        if ($cursos && mysqli_num_rows($cursos) > 0) : ?>
                            <?php while ($curso = mysqli_fetch_assoc($cursos)) : ?>
                                <tr>
                                    <td>#<?= $contador_cursos ?></td>
                                    <td><?= htmlspecialchars($curso['nome_curso']) ?></td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#cursoModal"
                                            data-action="editar"
                                            data-id="<?= $curso['id_curso'] ?>"
                                            data-nome="<?= htmlspecialchars($curso['nome_curso']) ?>">
                                            <i class="bi bi-pencil-square"></i> Editar
                                        </button>
                                    </td>
                                </tr>
                            <?php $contador_cursos++; endwhile; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="3" class="text-center py-4">Nenhum curso cadastrado ainda.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="cursoModal" tabindex="-1" aria-labelledby="cursoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="curso.php">
                <div class="modal-header">
                    <h5 class="modal-title" id="cursoModalLabel">Novo Curso</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="acao" id="cursoAction" value="criar">
                    <input type="hidden" name="id_curso" id="cursoId" value="">

                    <div class="mb-3">
                        <label for="nomeCurso" class="form-label">Nome do Curso</label>
                        <input type="text" id="nomeCurso" name="nome_curso" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-succes" id="cursoSubmitButton">Salvar Curso</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const cursoModal = document.getElementById('cursoModal');
    if (cursoModal) {
        cursoModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const action = button.getAttribute('data-action');
            const modalTitle = cursoModal.querySelector('.modal-title');
            const cursoAction = document.getElementById('cursoAction');
            const cursoId = document.getElementById('cursoId');
            const nomeCurso = document.getElementById('nomeCurso');
            const submitButton = document.getElementById('cursoSubmitButton');

            if (action === 'editar') {
                modalTitle.textContent = 'Editar Curso';
                cursoAction.value = 'editar';
                cursoId.value = button.getAttribute('data-id');
                nomeCurso.value = button.getAttribute('data-nome');
                submitButton.textContent = 'Salvar Alterações';
            } else {
                modalTitle.textContent = 'Novo Curso';
                cursoAction.value = 'criar';
                cursoId.value = '';
                nomeCurso.value = '';
                submitButton.textContent = 'Cadastrar Curso';
            }
        });
    }
</script>
