<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Alunos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <a class="navbar-brand" href="#">Administração de Alunos</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="cadastro.php">Cadastrar Aluno</a>
                    </li>
                    <li class="nav-item active">
                        <a class="nav-link" href="consultar.php">Consultar Aluno</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="apagar.php">Deletar Aluno</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="editar.php">Editar Aluno</a>
                    </li>
                </ul>
            </div>
        </nav>

        <div class="card">
            <h5 class="card-header">Consultar de Alunos</h5>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <!-- Formulário de Consulta Completa (mantido como POST) -->
                    <!-- Action vazio para apontar para a própria página -->
                    <form name="Cadastro" action="" method="POST" class="me-3">
                        <button class="btn btn-primary" type="submit" id="consulta-completa" name="consultar_tudo">Consultar Tudo</button>
                    </form>

                    <!-- Formulário de Busca Específica (GET) -->
                    <!-- Action vazio para apontar para a própria página -->
                    <form action="" method="GET" class="d-flex">
                        <!-- name="termo_busca" é lido pelo PHP via $_GET -->
                        <input name="termo_busca" class="form-control me-2" type="search" placeholder="Buscar ID ou Nome" aria-label="Search">
                        <button class="btn btn-outline-success" type="submit" name="buscar">Buscar</button>
                    </form>
                </div>
            </div>
        </div>

        <?php
        $servidor = "localhost";
        $usuario = "root";
        $senha = "";
        $dbname = "alunos";
        
        $strcon = mysqli_connect($servidor, $usuario, $senha, $dbname);

        if (!$strcon) {
            echo '<div class="alert alert-danger mt-3" role="alert">Erro ao conectar ao banco de dados: ' . mysqli_connect_error() . '</div>';
        } else {
            $consulta = "";
            $params = [];
            $paramTypes = "";
            $titulo_resultado = "Resultado da Consulta";

            // 1. Lógica para a BUSCA ESPECÍFICA (GET)
            if (isset($_GET['buscar']) && !empty($_GET['termo_busca'])) {
                $termo = filter_var($_GET['termo_busca'], FILTER_SANITIZE_STRING);
                // Consulta preparada para buscar por ID exato ou nome/sobrenome parcial
                $consulta = "SELECT * FROM aluno WHERE id_aluno = ? OR nome_aluno LIKE ? OR sobrenome_aluno LIKE ?";
                $likeTerm = "%" . $termo . "%";
                $params = [$termo, $likeTerm, $likeTerm];
                $paramTypes = "iss"; // i=inteiro, s=string, s=string
                $titulo_resultado = "Resultado da busca por: " . htmlspecialchars($termo);

            // 2. Lógica para CONSULTAR TUDO (POST)
            } elseif (isset($_POST['consultar_tudo'])) {
                $consulta = "SELECT * FROM aluno";
                $titulo_resultado = "Todos os Alunos Cadastrados";
            }
            
            // 3. Executa a consulta se alguma das condições acima for verdadeira
            if (!empty($consulta)) {
                
                // Usa Prepared Statements para segurança, mesmo na consulta "tudo"
                $stmt = $strcon->prepare($consulta);

                if (!empty($params)) {
                    // Chama bind_param dinamicamente para lidar com múltiplos parâmetros e tipos
                    $stmt->bind_param($paramTypes, ...$params);
                }
                
                $stmt->execute();
                $resultado = $stmt->get_result();

                echo '<h4 class="mt-4">' . $titulo_resultado . '</h4>';

                if ($resultado->num_rows > 0) {
                    echo '<div class="mt-2">';
                    echo '<table class="table table-striped table-hover">';
                    echo '<thead class="table-dark">';
                    echo '<tr>';
                    echo '<th>ID</th>';
                    echo '<th>NOME</th>';
                    echo '<th>SOBRENOME</th>';
                    echo '<th>SEXO</th>';
                    echo '</tr>';
                    echo '</thead>';
                    echo '<tbody>';

                    while ($registro = $resultado->fetch_assoc()) { 
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($registro['id_aluno']) . '</td>';
                        echo '<td>' . htmlspecialchars($registro['nome_aluno']) . '</td>';
                        echo '<td>' . htmlspecialchars($registro['sobrenome_aluno']) . '</td>';
                        echo '<td>' . htmlspecialchars($registro['sexo_aluno']) . '</td>';
                        echo '</tr>';
                    }

                    echo '</tbody>';
                    echo '</table>';
                    echo '</div>';
                } else {
                    echo '<div class="alert alert-info mt-3" role="alert">Nenhum aluno encontrado com os critérios especificados.</div>';
                }

                $stmt->close();
            }
            
            mysqli_close($strcon); // Fecha a conexão principal
        }
        ?>
        <!-- FIM DO PHP INTEGRADO -->

    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
        crossorigin="anonymous"></script>
</body>
</html>
