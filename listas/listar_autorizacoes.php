<div class="container py-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="h4">Autorizações Emitidas</h2>
            <p class="text-secondary mb-0">Histórico de todas as autorizações geradas no sistema.</p>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Aluno</th>
                            <th scope="col">Matrícula</th>
                            <th scope="col">Tipo</th>
                            <th scope="col">Observação</th>
                            <th scope="col">Entrada</th>
                            <th scope="col">Saída</th>
                            <th scope="col">Emissão</th>
                            <th scope="col">Horário</th>
                            <th scope="col">Ações</th>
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
                                $where_clauses[] = "(alunos.matricula = '$search')";
                            } else {
                                // É texto comum (nome)
                                $where_clauses[] = "(alunos.nome LIKE '%$search%')";
                            }
                        }

                        $where_sql = '';
                        if (!empty($where_clauses)) {
                            $where_sql = ' WHERE ' . implode(' AND ', $where_clauses);
                        }

                        $select_autorizacoes = mysqli_query($conn, "SELECT autorizacoes.*, alunos.nome, alunos.matricula FROM autorizacoes 
                        JOIN alunos ON autorizacoes.id_aluno = alunos.id_aluno
                        $where_sql ORDER BY autorizacoes.data_emissao DESC");

                        $num_rows = mysqli_num_rows($select_autorizacoes);
                        $contador_lista = 0;

                        if ($num_rows == 0) {
                            echo "<tr><td colspan='5'>Nenhuma autorização encontrada.</td></tr>";
                        } else {

                            while ($contador_lista < $num_rows) {

                                $autorizacoes = mysqli_fetch_assoc($select_autorizacoes);

                                $result_aluno = array(
                                    'nome' => $autorizacoes['nome'],
                                    'matricula' => $autorizacoes['matricula'],
                                );

                                $contador_lista++;

                        ?>

                                <tr>
                                    <td><?php echo $result_aluno['nome']; ?></td>
                                    <td><?php echo $result_aluno['matricula']; ?></td>

                                    <?php

                                    $tipo = $autorizacoes['tipo'];

                                    switch ($tipo) {

                                        case "saida_almoco":

                                    ?>
                                            <td> Saída para o almoço </td>
                                        <?php
                                            break;

                                        case "projetos_interdisciplinares":

                                        ?>
                                            <td> Projetos Interdisciplinares</td>
                                        <?php
                                            break;

                                        case "fardamento_incompleto":
                                        ?>
                                            <td>Fardamento incompleto</td>
                                        <?php
                                            break;

                                        case "saida":
                                        ?>
                                            <td>Saída</td>
                                        <?php
                                            break;

                                        case "atraso_entrada":
                                        ?>
                                            <td>Entrada/Atraso</td>
                                        <?php
                                            break;


                                        case "retorno":
                                        ?>
                                            <td>Saída com retorno</td>
                                        <?php
                                            break;

                                        case "projeto_interdiciplinares":
                                        ?>
                                            <td>Projetos interdiciplinares</td>
                                        <?php
                                            break;

                                        case "saida_com_retorno":
                                        ?>
                                            <td>Saída com retorno</td>
                                    <?php
                                            break;
                                    }


                                    ?>

                                    <td class="col-observacao"><?php echo $autorizacoes['observacao']; ?></td>

                                    <?php
                                    $tipo = $autorizacoes['tipo'];

                                    switch ($tipo) {

                                        case "saida_almoco":

                                    ?>
                                            <td>Sem horário</td>
                                            <td><?php echo $autorizacoes['saida']; ?></td>
                                        <?php
                                            break;

                                        case "projetos_interdisciplinares":

                                        ?>
                                            <td>Sem horário</td>
                                            <td><?php echo $autorizacoes['saida']; ?></td>
                                        <?php
                                            break;

                                        case "fardamento_incompleto":

                                        ?>
                                            <td colspan="2">Dia inteiro</td>
                                        <?php
                                            break;

                                        case "saida":
                                        ?>
                                            <td>Sem horário</td>
                                            <td><?php echo $autorizacoes['saida']; ?></td>
                                        <?php
                                            break;

                                        case "atraso_entrada":
                                        ?>
                                            <td><?php echo $autorizacoes['entrada']; ?></td>
                                            <td>Sem horário</td>
                                        <?php
                                            break;



                                        case "saida_com_retorno":
                                        ?>
                                            <td><?php echo $autorizacoes['entrada']; ?></td>
                                            <td><?php echo $autorizacoes['saida']; ?></td>
                                    <?php
                                            break;


                                        default:
                                    }

                                    ?>
                                    <td>
                                        <?php 
                                        $data_objeto = new DateTime($autorizacoes['data_emissao']);
                                                                        
                                        echo $data_objeto->format('d/m/Y'); 
                                        ?>
                                    </td>

                                    <td>
                                        <?php
                                        $data_objeto = new DateTime($autorizacoes['data_emissao']);
                                                                        
                                        echo $data_objeto->format('H:i:s'); 
                                        ?>
                                    </td>

                                    <td>
                                        <div class="d-inline-flex gap-2">
                                            <!-- Botão Editar Autorização -->
                                            <button type="button" class="btn btn-sm btn-outline-success"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editarAutorizacaoModal"
                                                data-id="<?= $autorizacoes['id'] ?>"
                                                data-aluno="<?= htmlspecialchars($autorizacoes['nome']) ?>"
                                                data-tipo="<?= $autorizacoes['tipo'] ?>"
                                                data-entrada="<?= $autorizacoes['entrada'] ?>"
                                                data-saida="<?= $autorizacoes['saida'] ?>"
                                                data-observacao="<?= htmlspecialchars($autorizacoes['observacao']) ?>">
                                                <i class="bi bi-pencil-square"></i> Editar
                                            </button>

                                            <!-- Botão Excluir Autorização -->
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#confirmDeleteModal"
                                                data-bs-id="<?php echo $autorizacoes['id'] ?>"
                                                data-bs-idAluno="<?php echo $autorizacoes['id_aluno'] ?>"
                                                data-bs-aluno="<?php echo $autorizacoes['nome'] ?>">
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





<!-- Modal Editar Autorização -->
<div class="modal fade" id="editarAutorizacaoModal" tabindex="-1" aria-labelledby="editarAutorizacaoModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="editarAutorizacaoModalLabel">Editar Autorização</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="editar.php?editar=autorizacao">

                <div class="modal-body">

                    <!-- ID Oculto da Autorização -->
                    <input type="hidden" id="editIdAutorizacao" name="id">

                    <!-- Campo Aluno Desabilitado -->
                    <div class="mb-3">
                        <label class="form-label fw-medium text-secondary">Aluno</label>
                        <input type="text" class="form-control bg-light" id="editNomeAluno" disabled readonly>
                    </div>

                    <!-- Campo Observações -->
                    <div class="mb-3">
                        <label class="form-label fw-medium text-secondary">Observações</label>
                        <textarea class="form-control" id="editObservacoes" name="obs" rows="3" placeholder="Descreva os detalhes da alteração..."></textarea>
                    </div>

                    <!-- Seleção do Tipo de Autorização (Estilizado em Verde) -->
                    <div class="mb-4">
                        <label class="form-label d-block fw-medium text-secondary">
                            Tipo de Autorização
                        </label>

                        <!-- Adicionado gap-1 para organizar os blocos quando quebrarem a linha na tela -->
                        <div class="btn-group w-100 flex-wrap gap-1" role="group" aria-label="Tipo de autorização para edição">

                            <input type="radio" class="btn-check" name="tipo_autorizacao" id="editTipoAtraso" value="atraso_entrada" onchange="alternarCamposHorarioEditar()">
                            <label class="btn btn-outline-success flex-fill rounded-0" for="editTipoAtraso">
                                Atraso / Entrada
                            </label>

                            <input type="radio" class="btn-check" name="tipo_autorizacao" id="editTipoSaida" value="saida" onchange="alternarCamposHorarioEditar()">
                            <label class="btn btn-outline-success flex-fill rounded-0" for="editTipoSaida">
                                Saída
                            </label>

                            <input type="radio" class="btn-check" name="tipo_autorizacao" id="editTipoRetorno" value="saida_com_retorno" onchange="alternarCamposHorarioEditar()">
                            <label class="btn btn-outline-success flex-fill rounded-0" for="editTipoRetorno">
                                Saída com Retorno
                            </label>

                            <input type="radio" class="btn-check" name="tipo_autorizacao" id="editTipoFardamento" value="fardamento_incompleto" onchange="alternarCamposHorarioEditar()">
                            <label class="btn btn-outline-success flex-fill rounded-0" for="editTipoFardamento">
                                Fardamento
                            </label>

                            <input type="radio" class="btn-check" name="tipo_autorizacao" id="editTipoAlmoco" value="saida_almoco" onchange="alternarCamposHorarioEditar()">
                            <label class="btn btn-outline-success flex-fill rounded-0" for="editTipoAlmoco">
                                Almoço
                            </label>

                            <input type="radio" class="btn-check" name="tipo_autorizacao" id="editTipoProjetos" value="projetos_interdisciplinares" onchange="alternarCamposHorarioEditar()">
                            <label class="btn btn-outline-success flex-fill rounded-0" for="editTipoProjetos">
                                Projetos
                            </label>

                        </div>
                    </div>

                    <!-- Seção de Horários Dinâmicos -->
                    <div class="row g-2">

                        <div class="col-md-6" id="editContainerEntrada" style="display:none;">
                            <div class="mb-3">
                                <label class="form-label small text-secondary">
                                    Horário de Entrada
                                </label>
                                <input type="time" class="form-control" id="editHorarioEntrada" name="horario_entrada">
                            </div>
                        </div>

                        <div class="col-md-6" id="editContainerSaida" style="display:none;">
                            <div class="mb-3">
                                <label class="form-label small text-secondary">
                                    Horário de Saída
                                </label>
                                <input type="time" class="form-control" id="editHorarioSaida" name="horario_saida">
                            </div>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <!-- Botão cancelar discreto com fundo apagado e borda cinza padrão -->
                    <button class="btn bg-light border text-secondary fw-medium" type="button" data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <!-- Botão de salvamento atualizado para Verde Escolar com ícone -->
                    <button class="btn btn-success px-4" type="submit">
                        <i class="bi bi-floppy me-1"></i> Salvar Alterações
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- Modal de Exclusão de Autorização -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog mt-5">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Excluir autorização de</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="excluir.php?excluir=autorizacao">
                <div class="modal-body">
                    <!-- IDs Originais Mantidos -->
                    <input type="hidden" id="deleteUserId" name="id" required>
                    <input type="hidden" id="alunoId" name="id_aluno" required>

                    <p class="mb-0">Deseja excluir esta autorização?</p>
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

        var idAluno = button.getAttribute('data-bs-idAluno');
        console.log("ID: ", idAluno);
        document.getElementById("alunoId").value = idAluno;

        var aluno = button.getAttribute('data-bs-aluno');
        console.log("ALUNO: ", aluno);

        var modalTitle = confirmDeleteModal.querySelector('.modal-title')
        modalTitle.textContent = 'Excluir autorização de "' + aluno + '"'

    })
</script>

<script type="text/javascript">
    var alunoModal = document.getElementById('alunoModal');
    if (alunoModal) {
        alunoModal.addEventListener('show.bs.modal', function(event) {
            // Botão que disparou o modal
            var button = event.relatedTarget;

            // Resgate dos atributos data-bs-* do botão
            var id = button.getAttribute('data-bs-id');
            var aluno = button.getAttribute('data-bs-aluno');
            var curso = button.getAttribute('data-bs-curso');
            var matricula = button.getAttribute('data-bs-matricula');
            var serie = button.getAttribute('data-bs-serie');

            // Logs de teste no console do navegador
            console.log("ID recuperado:", id);
            console.log("Nome recuperado:", aluno);
            console.log("Curso recuperado:", curso);
            console.log("Matrícula recuperada:", matricula);
            console.log("Série recuperada:", serie);

            // Inserção dos valores nos inputs do formulário do Modal
            document.getElementById("idAluno").value = id;
            document.getElementById("nomeAluno").value = aluno;
            document.getElementById("cursoAluno").value = curso;
            document.getElementById("matriculaAluno").value = matricula;
            document.getElementById("serieAluno").value = serie;
        });
    }
</script>



<script type="text/javascript">
    const modalEditar = document.getElementById('editarAutorizacaoModal');

    modalEditar.addEventListener('show.bs.modal', function(event) {

        const button = event.relatedTarget;

        document.getElementById('editIdAutorizacao').value =
            button.getAttribute('data-id');

        document.getElementById('editNomeAluno').value =
            button.getAttribute('data-aluno');

        document.getElementById('editObservacoes').value =
            button.getAttribute('data-observacao');

        document.getElementById('editHorarioEntrada').value =
            button.getAttribute('data-entrada') || '';

        document.getElementById('editHorarioSaida').value =
            button.getAttribute('data-saida') || '';

        const tipo = button.getAttribute('data-tipo');

        document.querySelectorAll(
            '#editarAutorizacaoModal input[name="tipo_autorizacao"]'
        ).forEach(r => r.checked = false);

        switch (tipo) {

            case 'atraso_entrada':
                document.getElementById('editTipoAtraso').checked = true;
                break;

            case 'saida':
                document.getElementById('editTipoSaida').checked = true;
                break;

            case 'saida_com_retorno':
                document.getElementById('editTipoRetorno').checked = true;
                break;

            case 'fardamento_incompleto':
                document.getElementById('editTipoFardamento').checked = true;
                break;

            case 'saida_almoco':
                document.getElementById('editTipoAlmoco').checked = true;
                break;

            case 'projetos_interdisciplinares':
                document.getElementById('editTipoProjetos').checked = true;
                break;
        }

        alternarCamposHorarioEditar();
    });

    function alternarCamposHorarioEditar() {

        const entrada =
            document.getElementById('editContainerEntrada');

        const saida =
            document.getElementById('editContainerSaida');

        entrada.style.display = 'none';
        saida.style.display = 'none';

        if (document.getElementById('editTipoAtraso').checked) {
            entrada.style.display = 'block';
        }

        if (document.getElementById('editTipoSaida').checked) {
            saida.style.display = 'block';
        }

        if (document.getElementById('editTipoRetorno').checked) {
            entrada.style.display = 'block';
            saida.style.display = 'block';
        }

        if (document.getElementById('editTipoAlmoco').checked) {
            saida.style.display = 'block';
        }

        if (document.getElementById('editTipoProjetos').checked) {
            saida.style.display = 'block';
        }
    }

    // var autorizacaoModal = document.getElementById('autorizacaoModal')
    // console.log("MODAL: ", autorizacaoModal)
    // autorizacaoModal.addEventListener('show.bs.modal', function(event) {
    //     console.log("EVENTO: ", event);

    //     var button = event.relatedTarget
    //     console.log("BUTTON: ", button);

    //     var id = button.getAttribute('data-bs-id');
    //     console.log("ID: ", id);
    //     document.getElementById("alunoId").value = id;

    //     var curso = button.getAttribute('data-bs-curso');
    //     console.log("CURSO: ", curso);
    //     document.getElementById("alunoCurso").value = curso;

    //     var serie = button.getAttribute('data-bs-serie');
    //     console.log("SÉRIE: ", serie);
    //     document.getElementById("alunoTurma").value = serie;

    //     var aluno = button.getAttribute('data-bs-aluno');
    //     console.log("ALUNO: ", aluno);
    //     document.getElementById("nomeAluno").value = aluno;

    // })
</script>

<script type="text/javascript">
    function alternarCamposHorario() {
        const tipoAtraso = document.getElementById('tipoAtraso').checked;
        const tipoSaida = document.getElementById('tipoSaida').checked;
        const tipoRetorno = document.getElementById('tipoRetorno').checked;
        const tipoFardamento = document.getElementById('tipoFardamento').checked;

        const containerEntrada = document.getElementById('containerEntrada');
        const containerSaida = document.getElementById('containerSaida');

        if (tipoAtraso) {
            containerEntrada.style.display = 'block';
            containerSaida.style.display = 'none';
            containerEntrada.style.order = '0';
            containerSaida.style.order = '1';
        } else if (tipoSaida) {
            containerEntrada.style.display = 'none';
            containerSaida.style.display = 'block';
            containerEntrada.style.order = '0';
            containerSaida.style.order = '1';
        } else if (tipoRetorno) {
            containerSaida.style.display = 'block';
            containerEntrada.style.display = 'block';
            containerSaida.style.order = '0';
            containerEntrada.style.order = '1';
        } else if (tipoFardamento) {
            containerEntrada.style.display = 'none';
            containerSaida.style.display = 'none';
            containerEntrada.style.order = '0';
            containerSaida.style.order = '1';
        }
    }
</script>