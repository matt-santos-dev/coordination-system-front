    <?php
    ?>

    <div class="container py-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="h4">Gestão de Alunos</h2>
                <p class="text-secondary mb-0">Lista completa de alunos cadastrados no sistema.</p>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Nome</th>
                                <th scope="col">Curso</th>
                                <th scope="col">Série</th>
                                <th scope="col">Matrícula</th>
                                <th scope="col">N° Autorizações</th>
                                <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php

                            // Construir a query com filtros
                            $where_clauses = array();

                            if (isset($_GET['pesquisa_global']) && !empty($_GET['pesquisa_global'])) {
                                $search = mysqli_real_escape_string($conn, $_GET['pesquisa_global']);

                                // Tentar separar matrícula (8 dígitos) de texto comum
                                if (preg_match('/^\d{8}$/', $search)) {
                                    // É uma matrícula
                                    $where_clauses[] = "(matricula = '$search')";
                                } else {
                                    // É texto comum (nome, etc)
                                    $where_clauses[] = "(nome LIKE '%$search%')";
                                }
                            }

                            $where_sql = '';
                            if (!empty($where_clauses)) {
                                $where_sql = ' WHERE ' . implode(' AND ', $where_clauses);
                            }

                            $select_alunos = mysqli_query($conn, "SELECT a.* 
                FROM alunos a
                INNER JOIN turmas t ON a.id_turma = t.id_turma
                $where_sql 
                ORDER BY t.id_serie ASC, t.id_curso ASC, a.num_autorizacoes DESC, nome ASC");


                            $num_rows = mysqli_num_rows($select_alunos);
                            $contador_lista = 0;

                            if ($num_rows == 0) {

                                echo "<tr><td colspan='5'>Nenhum aluno encontrado.</td></tr>";
                            } else {

                                while ($contador_lista < $num_rows) {

                                    $alunos = mysqli_fetch_assoc($select_alunos);

                                    $turma_aluno = $alunos['id_turma'];

                                    $select_turma = mysqli_query($conn, "SELECT id_curso, id_serie FROM turmas WHERE id_turma = $turma_aluno ");

                                    $result_turma = mysqli_fetch_assoc($select_turma);

                                    $curso_aluno = $result_turma['id_curso'];
                                    $serie_aluno = $result_turma['id_serie'];

                                    $select_curso = mysqli_query($conn, "SELECT nome_curso FROM cursos WHERE id_curso = $curso_aluno");
                                    $select_serie = mysqli_query($conn, "SELECT nome_serie FROM series WHERE id_serie = $serie_aluno");

                                    $result_curso = mysqli_fetch_assoc($select_curso);
                                    $result_serie = mysqli_fetch_assoc($select_serie);

                                    $contador_lista++;

                            ?>

                                    <tr>
                                        <td><?php echo $alunos['nome']; ?></td>
                                        <td><?php echo $result_curso['nome_curso'] ?? 'Não encontrado'; ?></td>
                                        <td><?php echo $result_serie['nome_serie'] ?? 'Não encontrada'; ?></td>
                                        <td><?php echo $alunos['matricula']; ?></td>
                                        <td><?php echo $alunos['num_autorizacoes']; ?></td>

                                        <td>
                                            <div class="d-inline-flex gap-2">
                                                <!-- Botão Editar Aluno -->
                                                <button type="button" class="btn btn-sm btn-outline-success"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#alunoModal"
                                                    data-bs-id="<?php echo $alunos['id_aluno']; ?>"
                                                    data-bs-aluno="<?php echo $alunos['nome']; ?>"
                                                    data-bs-matricula="<?php echo $alunos['matricula']; ?>"
                                                    data-bs-turma="<?php echo $alunos['id_turma']; ?>">
                                                    <i class="bi bi-pencil-square"></i> Editar
                                                </button>

                                                <!-- Botão Modal Autorização -->
                                                <button type="button" class="btn btn-sm btn-outline-success"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#autorizacaoModal"
                                                    data-bs-curso="<?php echo $curso_aluno; ?>"
                                                    data-bs-serie="<?php echo $serie_aluno; ?>"
                                                    data-bs-id="<?php echo $alunos['id_aluno']; ?>"
                                                    data-bs-aluno="<?php echo $alunos['nome']; ?>">
                                                    <i class="bi bi-hand-thumbs-up"></i> Autorizar
                                                </button>

                                                <!-- Botão Excluir Aluno -->
                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#confirmDeleteModal"
                                                    data-bs-id="<?php echo $alunos['id_aluno']; ?>"
                                                    data-bs-aluno="<?php echo $alunos['nome']; ?>">
                                                    <i class="bi bi-trash"></i> Excluir
                                                </button>
                                            </div>

                                        </td>
                                    </tr>
                            <?php
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>





    <!-- Modal AUTORIZAÇÕES -->
    <div class="modal fade" id="autorizacaoModal" tabindex="-1" aria-labelledby="autorizacaoModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="autorizacaoModalLabel">Autorizações</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="autorizacao.php">
                    <div class="modal-body">
                        <!-- Campos Ocultos Mantidos -->
                        <input type="hidden" id="alunoId" name="id" required>
                        <input type="hidden" id="alunoCurso" name="curso" required>
                        <input type="hidden" id="alunoSerie" name="serie" required>
                        <input type="hidden" id="nomeAluno" name="aluno" required>

                        <!-- Campo Nome do Aluno -->
                        <div class="mb-3">
                            <label class="form-label fw-medium text-secondary">Nome do Aluno:</label>
                            <input type="text" class="form-control bg-light" id="modalNomeAluno" disabled>
                        </div>

                        <!-- Campo Observações -->
                        <div class="mb-3">
                            <label class="form-label fw-medium text-secondary">Observações:</label>
                            <textarea class="form-control" id="observacoes" name="obs" rows="3" placeholder="Descreva detalhes ou observações adicionais"></textarea>
                        </div>

                        <!-- Tipo de Autorização (Estilizado em Verde) -->
                        <div class="mb-4">
                            <label class="form-label d-block fw-medium text-secondary">Tipo de Autorização:</label>
                            <!-- Adicionado gap-1 para organizar os botões retangulares quando quebrarem linha -->
                            <div class="btn-group w-100 flex-wrap gap-1" role="group" aria-label="Tipo de autorização">

                                <input type="radio" class="btn-check" name="tipo_autorizacao" id="tipoAtraso" value="atraso_entrada" checked autocomplete="off" onchange="alternarCamposHorario()">
                                <label class="btn btn-outline-success flex-fill rounded-0" for="tipoAtraso">Atraso / Entrada</label>

                                <input type="radio" class="btn-check" name="tipo_autorizacao" id="tipoSaida" value="saida" autocomplete="off" onchange="alternarCamposHorario()">
                                <label class="btn btn-outline-success flex-fill rounded-0" for="tipoSaida">Saída</label>

                                <input type="radio" class="btn-check" name="tipo_autorizacao" id="tipoRetorno" value="saida_com_retorno" autocomplete="off" onchange="alternarCamposHorario()">
                                <label class="btn btn-outline-success flex-fill rounded-0" for="tipoRetorno">Saída com retorno</label>

                                <input type="radio" class="btn-check" name="tipo_autorizacao" id="tipoFardamento" value="fardamento_incompleto" autocomplete="off" onchange="alternarCamposHorario()">
                                <label class="btn btn-outline-success flex-fill rounded-0" for="tipoFardamento">Fardamento incompleto</label>

                                <input type="radio" class="btn-check" name="tipo_autorizacao" id="tipoProjetos" value="projetos_interdisciplinares" autocomplete="off" onchange="alternarCamposHorario()">
                                <label class="btn btn-outline-success flex-fill rounded-0" for="tipoProjetos">Projetos interdisciplinares</label>

                                <input type="radio" class="btn-check" name="tipo_autorizacao" id="tipoAlmoco" value="saida_almoco" autocomplete="off" onchange="alternarCamposHorario()">
                                <label class="btn btn-outline-success flex-fill rounded-0" for="tipoAlmoco">Liberação almoço</label>
                            </div>
                        </div>

                        <!-- Seção de Horários Dinâmicos -->
                        <div class="row g-2">
                            <!-- Horário de Entrada / Atraso -->
                            <div class="col-md-6" id="containerEntrada">
                                <div class="mb-3">
                                    <label for="horarioEntrada" class="form-label small text-secondary">Horário de Entrada:</label>
                                    <input type="time" class="form-control" id="horarioEntrada" name="horario_entrada">
                                </div>
                            </div>

                            <!-- Horário Retorno -->
                            <div class="col-md-6" id="containerRetorno" style="display: none;">
                                <div class="mb-3">
                                    <label for="horarioRetorno" class="form-label small text-secondary">Horário de Retorno:</label>
                                    <input type="time" class="form-control" id="horarioRetorno" name="horario_retorno">
                                </div>
                            </div>

                            <!-- Horário de Saída -->
                            <div class="col-md-6" id="containerSaida" style="display: none;">
                                <div class="mb-3">
                                    <label for="horarioSaida" class="form-label small text-secondary">Horário de Saída:</label>
                                    <input type="time" class="form-control" id="horarioSaida" name="horario_saida">
                                </div>
                            </div>

                            <!-- Horário de saída para o almoço -->
                            <div class="col-md-6" id="containerAlmoco" style="display: none;">
                                <div class="mb-3">
                                    <label for="saidaAlmoco" class="form-label small text-secondary">Horário de Saída para Almoço:</label>
                                    <input type="time" class="form-control" id="saidaAlmoco" name="saida_almoco">
                                </div>
                            </div>

                            <!-- Horário de projetos interdisciplinares -->
                            <div class="col-md-6" id="containerProjetos" style="display: none;">
                                <div class="mb-3">
                                    <label for="saidaProjetos" class="form-label small text-secondary">Horário do Projeto:</label>
                                    <input type="time" class="form-control" id="saidaProjetos" name="projetos_interdisciplinares">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <!-- Botão cancelar discreto com fundo apagado e borda padrão do seu sistema -->
                        <button type="button" class="btn bg-light border text-secondary fw-medium" data-bs-dismiss="modal">Cancelar</button>
                        <!-- Botão de submissão alterado para o verde institucional do sistema -->
                        <button type="submit" class="btn btn-success px-4"><i class="bi bi-printer me-1"></i> Imprimir</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de EDIÇÃO DO ALUNO -->
    <div class="modal fade" id="alunoModal" tabindex="-1" aria-labelledby="alunoModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="alunoModalLabel">Editar Aluno</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="editar.php?editar=aluno">
                    <div class="modal-body">
                        <!-- ID Oculto do Aluno -->
                        <input type="hidden" id="editEditarId" name="id">

                        <!-- Campo Nome -->
                        <div class="mb-3">
                            <label class="form-label fw-medium text-secondary">Nome do Aluno:</label>
                            <input type="text" class="form-control" id="editNome" name="nome" required>
                        </div>

                        <!-- Campo Matrícula -->
                        <div class="mb-3">
                            <label class="form-label fw-medium text-secondary">Matrícula:</label>
                            <input type="text" class="form-control" id="editMatricula" name="matricula" required>
                        </div>

                        <!-- Campo Seleção de Turma -->
                        <div class="mb-3">
                            <label class="form-label fw-medium text-secondary">Turma:</label>
                            <select class="form-select" id="editTurma" name="id_turma" required>
                                <option value="">Selecione uma turma</option>
                                <?php
                                // Lista as turmas disponíveis para o usuário escolher na edição (Ordenado por Curso e Série)
                                $todas_turmas = mysqli_query($conn, "SELECT t.id_turma, c.nome_curso, s.nome_serie FROM turmas t 
                            INNER JOIN cursos c ON t.id_curso = c.id_curso 
                            INNER JOIN series s ON t.id_serie = s.id_serie
                            ORDER BY c.nome_curso ASC, s.nome_serie ASC");

                                while ($t = mysqli_fetch_assoc($todas_turmas)) {
                                    echo "<option value='" . $t['id_turma'] . "'>" . $t['nome_curso'] . " - " . $t['nome_serie'] . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <!-- Botão de cancelar discreto com fundo apagado e borda padrão do seu sistema -->
                        <button type="button" class="btn bg-light border text-secondary fw-medium" data-bs-dismiss="modal">Cancelar</button>
                        <!-- Botão de salvamento alterado para o verde institucional do sistema -->
                        <button type="submit" class="btn btn-success px-4"><i class="bi bi-floppy me-1"></i> Salvar Alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>



    <!-- Modal EXCLUIR ALUNO -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog mt-5">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Excluir de</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="excluir.php?excluir=aluno">
                    <div class="modal-body">
                        <!-- IDs Originais Mantidos -->
                        <input type="hidden" id="deleteUserId" name="id" required>
                        <p class="mb-0">Deseja excluir este aluno?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
                        <button type="submit" class="btn btn-danger">Sim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>




    <script type="text/javascript">
        var confirmDeleteModal = document.getElementById('confirmDeleteModal')
        console.log("MODAL: ", confirmDeleteModal)
        confirmDeleteModal.addEventListener('show.bs.modal', function(event) {
            console.log("EVENTO: ", event);

            var button = event.relatedTarget
            console.log("BUTTON: ", button);

            var id = button.getAttribute('data-bs-id');
            console.log("ID: ", id);
            document.getElementById("deleteUserId").value = id;

            var aluno = button.getAttribute('data-bs-aluno');
            console.log("ALUNO: ", aluno);

            var modalTitle = confirmDeleteModal.querySelector('.modal-title')
            modalTitle.textContent = 'Excluir "' + aluno + '"'

        })
    </script>



    <script type="text/javascript">
        var alunoModal = document.getElementById('alunoModal');
        if (alunoModal) {
            alunoModal.addEventListener('show.bs.modal', function(event) {
                var button = event.relatedTarget;

                var id = button.getAttribute('data-bs-id');
                var aluno = button.getAttribute('data-bs-aluno');
                var matricula = button.getAttribute('data-bs-matricula');
                var turma = button.getAttribute('data-bs-turma');

                // Campos do modal de edição
                var inputId = document.getElementById('editEditarId');
                var inputNome = document.getElementById('editNome');
                var inputMatricula = document.getElementById('editMatricula');
                var selectTurma = document.getElementById('editTurma');

                if (inputId) inputId.value = id || '';
                if (inputNome) inputNome.value = aluno || '';
                if (inputMatricula) inputMatricula.value = matricula || '';
                if (selectTurma) selectTurma.value = turma || '';
            });
        }
    </script>



    <script type="text/javascript">
        var autorizacaoModal = document.getElementById('autorizacaoModal');
        if (autorizacaoModal) {
            autorizacaoModal.addEventListener('show.bs.modal', function(event) {
                var button = event.relatedTarget;

                var id = button.getAttribute('data-bs-id');
                var curso = button.getAttribute('data-bs-curso');
                var serie = button.getAttribute('data-bs-serie');
                var aluno = button.getAttribute('data-bs-aluno');

                if (document.getElementById("alunoId")) document.getElementById("alunoId").value = id || '';
                if (document.getElementById("alunoCurso")) document.getElementById("alunoCurso").value = curso || '';
                if (document.getElementById("alunoSerie")) document.getElementById("alunoSerie").value = serie || '';
                if (document.getElementById("nomeAluno")) document.getElementById("nomeAluno").value = aluno || '';
                if (document.getElementById("modalNomeAluno")) document.getElementById("modalNomeAluno").value = aluno || '';
            });
        }
    </script>

    <script type="text/javascript">
        function alternarCamposHorario() {
            // Captura o estado de cada rádio
            const tipoAtraso = document.getElementById('tipoAtraso').checked;
            const tipoSaida = document.getElementById('tipoSaida').checked;
            const tipoRetorno = document.getElementById('tipoRetorno').checked;
            const tipoFardamento = document.getElementById('tipoFardamento').checked;
            const tipoAlmoco = document.getElementById('tipoAlmoco').checked;
            const tipoProjetos = document.getElementById('tipoProjetos').checked;

            // Captura os containers de exibição
            const containerEntrada = document.getElementById('containerEntrada');
            const containerSaida = document.getElementById('containerSaida');
            const containerRetorno = document.getElementById('containerRetorno');
            const containerAlmoco = document.getElementById('containerAlmoco');
            const containerProjetos = document.getElementById('containerProjetos');

            // Lógica de exibição condicional (Modifique se quiser comportamentos diferentes)
            containerEntrada.style.display = (tipoFardamento) ? 'none' : 'none';
            containerEntrada.style.display = (tipoAtraso) ? 'block' : 'none';
            containerSaida.style.display = (tipoSaida || tipoRetorno) ? 'block' : 'none';
            containerRetorno.style.display = tipoRetorno ? 'block' : 'none';
            containerAlmoco.style.display = tipoAlmoco ? 'block' : 'none';
            containerProjetos.style.display = tipoProjetos ? 'block' : 'none';
        }
    </script>