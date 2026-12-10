    <?php
    session_start();
    // echo "<pre>";
    // var_dump($_SESSION);
    include "conexao.php";

    if (!isset($_SESSION['acesso'])) {
        $_SESSION['mensagem'] = "Acesso negado! Faça login para acessar o sistema.";
        header("Location: login.php");
        exit();
    }
    if (isset($_SESSION['reg_acesso']) && $_SESSION['reg_acesso'] === true) {
        $id_usuario = $_SESSION['id_usuario'];

        $insert_acesso = mysqli_query($conn, "INSERT INTO acessos (id_usuario, data_acesso) VALUES ('$id_usuario', NOW())");
        $_SESSION['reg_acesso'] = false;
    }

    // var_dump($_SESSION);
    function verificarInternet()
    {

        $conectado = @fsockopen("8.8.8.8", 53, $errno, $errstr, 2);

        if ($conectado) {
            fclose($conectado);
            return true;
        }
        return false;
    }

    $useLocalBootstrap = !verificarInternet();

    $cursos_alunos = mysqli_query($conn, "SELECT id_curso, nome_curso FROM cursos ORDER BY nome_curso");
    ?>

    <!DOCTYPE html>
    <html lang="pt-br">

    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="bootstrap/bootstrap.min.css">

        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

        <style>

        </style>

        <!-- BARRA DE MENUS -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
            <div class="container-fluid">
                <!-- Nome do Sistema em Verde Escolar -->
                <a class="navbar-brand fw-bold" href="dashboard.php">
                    <i class="bi bi-mortarboard-fill"></i> Sistema Coordenação
                </a>

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                        <!-- Alunos -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle fw-medium" href="#" id="navbarDropdownAlunos" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-fill"></i> Alunos
                            </a>
                            <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="navbarDropdownAlunos">
                                <li>
                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#importarCsvModal">
                                        <i class="bi bi-filetype-csv text-success me-2"></i>Importar arquivo CSV
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#cadastroalunoModal">
                                        <i class="bi bi-person-plus-fill text-success me-2"></i>Cadastrar
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#" onclick="listarAlunos()">
                                        <i class="bi bi-list-ul text-success me-2"></i>Listar Alunos
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- Autorizações -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle fw-medium" href="#" id="navbarDropdownAutorizacoes" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-check-circle-fill"></i> Autorizações
                            </a>
                            <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="navbarDropdownAutorizacoes">
                                <li>
                                    <a class="dropdown-item" href="#" onclick="listarAutorizacoes()">
                                        <i class="bi bi-list-ul text-success me-2"></i>Listar Autorizações
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- Turmas -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle fw-medium" href="#" id="navbarDropdownTurmas" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-people-fill"></i> Turmas
                            </a>
                            <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="navbarDropdownTurmas">
                                <li>
                                    <a class="dropdown-item" href="#" onclick="listarTurmas()">
                                        <i class="bi bi-list-ul text-success me-2"></i>Listar Turmas
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- Cursos -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle fw-medium" href="#" id="navbarDropdownCursos" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-book-fill"></i> Cursos
                            </a>
                            <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="navbarDropdownCursos">
                                <li>
                                    <a class="dropdown-item" href="#" onclick="listarCursos()">
                                        <i class="bi bi-list-ul text-success me-2"></i>Listar Cursos
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- Acessos -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle fw-medium" href="#" id="navbarDropdownAcessos" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-clock-fill"></i> Acessos
                            </a>
                            <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="navbarDropdownAcessos">
                                <li>
                                    <a class="dropdown-item" href="#" onclick="listarAcessos()">
                                        <i class="bi bi-list-ul text-success me-2"></i>Listar Acessos
                                    </a>
                                </li>
                            </ul>
                        </li>

                    </ul>

                    <!-- Botão Sair Discreto com Borda e Fundo Apagado -->
                    <button class="btn bg-light border text-danger fw-medium px-3 ms-2" type="button" data-bs-toggle="modal" data-bs-target="#confirmesairModal">
                        <i class="bi bi-box-arrow-right me-1"></i> Sair
                    </button>



                </div>
            </div>
        </nav>
        <!-- BARRA DE MENUS -->

        <?php
        // 1. Captura a lista da URL de forma segura mantendo o nome original da variável
        $lista = isset($_GET['lista']) ? $_GET['lista'] : 'alunos';

        // 2. BARRA DE PESQUISA (Aparece se NÃO for turmas e NÃO for cursos)
        if (isset($_GET['lista']) && ($lista === 'autorizacoes' || $lista === 'acessos' || $lista === 'alunos')) {
        ?>
            <!-- BARRA DE PESQUISA -->
            <div class="container-fluid mt-4">
                <form method="GET" action="dashboard.php" class="d-flex gap-2 mx-auto" style="max-width: 800px;">
                    <!-- Manter a lista ativa -->
                    <input type="hidden" name="lista" value="<?= htmlspecialchars($lista) ?>">

                    <!-- Grupo de Input Minimalista (Fundo Branco) -->
                    <div class="input-group shadow-sm rounded">
                        <span class="input-group-text bg-white text-muted border-end-0">
                            <i class="bi bi-search text-success"></i>
                        </span>
                        <input type="text" class="form-control border-start-0 ps-1" id="pesquisaGlobal" name="pesquisa_global"
                            placeholder="Pesquisar por nome, matrícula, ou login..."
                            value="<?= isset($_GET['pesquisa_global']) ? htmlspecialchars($_GET['pesquisa_global']) : '' ?>">
                    </div>

                    <!-- Botão Buscar em Verde Institucional -->
                    <button type="submit" class="btn btn-success shadow-sm px-4">
                        Pesquisar
                    </button>

                    <!-- Botão Limpar Neutro -->
                    <?php if (isset($_GET['pesquisa_global']) && !empty($_GET['pesquisa_global'])) { ?>
                        <a href="dashboard.php?lista=<?= htmlspecialchars($lista) ?>" class="btn btn-light border text-secondary text-nowrap shadow-sm">
                            <i class="bi bi-arrow-clockwise"></i> Limpar
                        </a>
                    <?php } ?>
                </form>
            </div>
            <div class="container-fluid">
                <div id="mainContent">
                <?php
            }
            if (isset($_GET['lista']) && $_GET['lista'] == 'alunos') {
                include "listas/listar_alunos.php";
            } elseif ($lista == 'autorizacoes') {
                include "listas/listar_autorizacoes.php";
            } elseif ($lista == 'acessos') {
                include "listas/listar_acessos.php";
            } elseif ($lista == 'turmas') {
                include "listas/listar_turmas.php";
            } elseif ($lista == 'cursos') {
                include "listas/listar_cursos.php";
            } else {
                include "cards.php";
            }
                ?>

                </div>
            </div>


            </div>

            <script type="text/javascript">
                function listarAlunos() {
                    window.location.href = 'dashboard.php?lista=alunos';
                }

                function listarAutorizacoes() {
                    window.location.href = 'dashboard.php?lista=autorizacoes';
                }

                function listarAcessos() {
                    window.location.href = 'dashboard.php?lista=acessos';
                }

                function listarTurmas() {
                    window.location.href = 'dashboard.php?lista=turmas';
                }

                function listarCursos() {
                    window.location.href = 'dashboard.php?lista=cursos';
                }
            </script>


            <?php
            if (isset($_GET['process'])) {

                if ($_GET['process'] === 'true') { ?>
                    <script>
                        var sucessoModal = new bootstrap.Modal(document.getElementById('sucessoModal'));
                        sucessoModal.show();
                    </script>
                <?php
                } elseif ($_GET['process'] === 'false') { ?>
                    <script>
                        var erroModal = new bootstrap.Modal(document.getElementById('erroModal'));
                        erroModal.show();
                    </script>
            <?php
                }
            } else {
            }
            ?>



            <?php
            if (isset($_GET['insert'])) {

                if ($_GET['insert'] === 'true') { ?>
                    <script>
                        var sucessoModal = new bootstrap.Modal(document.getElementById('sucessoModal'));
                        sucessoModal.show();
                    </script>
                <?php } else { ?>
                    <script>
                        var erroModal = new bootstrap.Modal(document.getElementById('erroModal'));
                        erroModal.show();
                    </script>
                <?php
                }
            }

            if (isset($_GET['value'])) {
                if ($_GET['value'] === 'false') { ?>

                    <script>
                        var invalidoModal = new bootstrap.Modal(document.getElementById('invalidoModal'));
                        invalidoModal.show();
                    </script>

                <?php } else { ?>

                    <script>
                        var invalidoModal = new bootstrap.Modal(document.getElementById('invalidoModal'));
                        invalidoModal.show();
                    </script>
            <?php
                }
            }
            ?>


            <!-- Modal Confirmar Saída -->
            <div class="modal fade" id="confirmesairModal" tabindex="-1" aria-labelledby="confirmesairModalLabel" aria-hidden="true">
                <div class="modal-dialog mt-5">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title text-danger" id="confirmesairModalLabel">
                                <i class="bi bi-box-arrow-right"></i> Sair do Sistema
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-0">Você tem certeza que deseja encerrar a sua sessão atual?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn bg-light border text-secondary fw-medium" data-bs-dismiss="modal">Cancelar</button>

                            <a href="login.php" class="btn btn-danger px-4">Confirmar</a>
                        </div>
                    </div>
                </div>
            </div>



            <!-- Modal CADASTRO ALUNO -->
            <div class="modal fade" id="cadastroalunoModal" tabindex="-1" aria-labelledby="cadastroAlunoLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-primary text-white">
                            <div>
                                <h5 class="modal-title" id="cadastroAlunoLabel">Cadastro de Aluno</h5>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Fechar"></button>
                        </div>

                        <form method="POST" action="cadastro.php">
                            <div class="modal-body">
                                <div class="row gx-3 gy-3">

                                    <!-- Campo Nome -->
                                    <div class="col-md-7">
                                        <label class="form-label fw-medium text-secondary" for="nomeAluno">Nome do aluno</label>
                                        <input type="text" class="form-control" id="nomeAluno" name="nomeAluno"
                                            placeholder="Nome completo do aluno" required>
                                    </div>

                                    <!-- Campo Matrícula -->
                                    <div class="col-md-5">
                                        <label class="form-label fw-medium text-secondary" for="matriculaAluno">Matrícula</label>
                                        <input type="text" class="form-control" id="matriculaAluno"
                                            name="matriculaAluno" placeholder="00001234" maxlength="8" minlength="8" required>
                                        <div class="form-text small text-muted">Utilize 8 dígitos sem pontos ou traços.</div>
                                    </div>

                                    <!-- Seleção de Curso -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-medium text-secondary" for="curso">Curso</label>
                                        <select id="curso" name="id_curso" class="form-select" required>
                                            <option value="" selected disabled>Selecione o curso</option>
                                            <?php if ($cursos_alunos && mysqli_num_rows($cursos_alunos) > 0) : ?>
                                                <?php while ($curso = mysqli_fetch_assoc($cursos_alunos)) : ?>
                                                    <option value="<?= $curso['id_curso'] ?>"><?= htmlspecialchars($curso['nome_curso']) ?></option>
                                                <?php endwhile; ?>
                                            <?php else : ?>
                                                <option value="" disabled>Nenhum curso disponível</option>
                                            <?php endif; ?>
                                        </select>
                                    </div>

                                    <!-- Seleção de Série -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-medium text-secondary" for="serie">Série</label>
                                        <select id="serie" name="id_serie" class="form-select" required>
                                            <option value="" selected disabled>Selecione a série</option>
                                            <option value="1">1º Ano</option>
                                            <option value="2">2º Ano</option>
                                            <option value="3">3º Ano</option>
                                        </select>
                                    </div>

                                </div>
                            </div>

                            <div class="modal-footer">
                                <!-- Botão cancelar discreto com fundo apagado e borda cinza padrão -->
                                <button type="button" class="btn bg-light border text-secondary fw-medium" data-bs-dismiss="modal">Cancelar</button>
                                <!-- Botão de salvamento alterado para o verde institucional do sistema -->
                                <button type="submit" class="btn btn-success px-4"><i class="bi bi-floppy me-1"></i> Cadastrar aluno</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal IMPORTAR CSV -->
            <div class="modal fade" id="importarCsvModal" tabindex="-1" aria-labelledby="importarCsvModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="importarCsvModalLabel">
                                <i class="bi bi-file-earmark-arrow-up"></i> Importar Arquivo CSV
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <form method="POST" action="importacao.php" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="arquivoCsv" class="form-label">Selecione o arquivo (.csv)</label>
                                    <input class="form-control" type="file" id="arquivoCsv" name="arquivo_csv"
                                        accept=".csv" required>
                                    <div class="form-text">Certifique-se de que o arquivo está no formato UTF-8 para
                                        evitar erros de acentuação.</div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-upload"></i> Enviar Arquivo
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


            <!-- Sucesso Modal -->
            <div class="modal fade" id="sucessoModal" tabindex="-1" aria-labelledby="sucessoModalLabel" aria-hidden="true">
                <div class="modal-dialog mt-5">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title text-success" id="sucessoModalLabel">
                                <i class="bi bi-check-lg"></i> Sucesso!
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-0">Operação realizada com sucesso!</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn bg-light border text-secondary fw-medium" data-bs-dismiss="modal">Fechar</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Sucesso Modal -->

            <!-- Erro Modal -->
            <div class="modal fade" id="erroModal" tabindex="-1" aria-labelledby="erroModalLabel" aria-hidden="true">
                <div class="modal-dialog mt-5">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title text-danger" id="erroModalLabel">
                                <i class="bi bi-x-lg"></i> Erro!
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-0">Erro na operação!</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn bg-light border text-secondary fw-medium" data-bs-dismiss="modal">Fechar</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Erro Modal -->


            <!-- IMPORTANTE: Mover o carregamento do Bootstrap JS para antes da lógica do modal -->
            <script src="bootstrap/bootstrap.bundle.min.js"></script>

            <?php
            if (isset($_GET['process'])) {
                // Escapa o valor do PHP com segurança para uso direto no ecossistema do JavaScript
                $targetModal = ($_GET['process'] === 'true') ? 'sucessoModal' : 'erroModal';
            ?>
                <script>
                    // O load garante que as imagens, estilos e scripts (Bootstrap) estejam 100% carregados na memória
                    window.addEventListener('load', function() {
                        var modalEl = document.getElementById('<?= $targetModal ?>');
                        if (modalEl && typeof bootstrap !== 'undefined') {
                            var myModal = new bootstrap.Modal(modalEl);
                            myModal.show();
                        } else {
                            console.error("Erro: O Bootstrap ou o elemento do modal não foi encontrado.");
                        }
                    });
                </script>
            <?php } ?>

            <script>
                window.addEventListener('load', () => {
                    console.log("Status do Instanciamento do Bootstrap:", typeof bootstrap);
                });
            </script>

            <!-- RODAPÉ -->
            <footer class="py-2 my-0 border-top">
                <p class="text-center text-muted">&copy; EEEP Jaime Alencar de Oliveira <?= date("Y") ?></p>
            </footer>
            <!-- RODAPÉ -->

            </body>


    </html>