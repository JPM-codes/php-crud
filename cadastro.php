<!DOCTYPE html>
<html lang="pt-br">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Cadastro aluno</title>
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
					<li class="nav-item active">
						<a class="nav-link" href="cadastro.php">Cadastrar Aluno</a> <!-- Link atualizado -->
					</li>
					<li class="nav-item">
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
			<h5 class="card-header">Cadastro de Alunos</h5>
			<div class="card-body">
                <!-- AQUI: action aponta para a própria página 'cadastro.php' -->
				<form name="Cadastro" action="cadastro.php" method="POST">
					<div class="input-group mb-3">
						<span class="input-group-text">Nome: </span>
						<input type="text" class="form-control" name="nome_aluno" placeholder="Digite o nome do aluno"
							aria-label="Nome do aluno" aria-describedby="nome_aluno" required>
					</div>
					<div class="input-group mb-3">
						<span class="input-group-text">Sobrenome: </span>
						<input type="text" class="form-control" placeholder="Digite o sobrenome do aluno"
							aria-label="Nome do aluno" aria-describedby="sobrenome_aluno" name="sobrenome_aluno" required>
					</div>
					<div class="input-group mb-3">
						<span class="input-group-text" id="sexo_aluno">Sexo: </span>
						<select class="form-select" name="sexo_aluno" id="sexo_aluno" required> 
							<option value="" selected>Selecione um sexo</option>
							<option value="M">Masculino</option>
							<option value="F">Feminino</option>
							<option value="O">Outro</option>
						</select>
					</div>
                    <!-- AQUI: name do botão é 'enviar' -->
					<button class="btn btn-primary" type="submit" name="enviar" id="enviar">Cadastrar</button>
				</form>
			</div>
		</div>

        <!-- AQUI COMEÇA O PHP CORRIGIDO -->
        <?php
            // Verifica se o botão com o 'name="enviar"' foi pressionado
            if (isset($_POST['enviar'])) {
                $nome = $_POST['nome_aluno'];
                $sobrenome = $_POST['sobrenome_aluno'];
                $sexo = $_POST['sexo_aluno'];

                $servidor = "localhost";
                $usuario = "root";
                $senha = "";
                $dbname = "alunos";

                // Conexão com o banco de dados
                $strcon = mysqli_connect($servidor, $usuario, $senha, $dbname);

                if (!$strcon) {
                    // Erro de conexão
                    die('<div class="alert alert-danger mt-3" role="alert">Erro ao conectar ao banco de dados: ' . mysqli_connect_error() . '</div>');
                }

                // Inserção dos dados
                $incluir = "INSERT INTO aluno (nome_aluno, sobrenome_aluno, sexo_aluno) VALUES ('$nome', '$sobrenome', '$sexo')";
                
                if (mysqli_query($strcon, $incluir)) {
                    // Sucesso no cadastro (ASPAS SIMPLES DENTRO DAS ASPAS DUPLAS)
                    echo "<div class='alert alert-success mt-3' role='alert'>Aluno cadastrado com sucesso!</div>";
                } else {
                    // Erro na query de inserção (ASPAS SIMPLES DENTRO DAS ASPAS DUPLAS)
                    echo "<div class='alert alert-danger mt-3' role='alert'>Erro ao cadastrar aluno: " . mysqli_error($strcon) . "</div>";
                }

                mysqli_close($strcon);
            }
        ?>
        <!-- FIM DO PHP -->

	</div>

	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
		integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
		crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
		integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
		crossorigin="anonymous"></script>
</body>

</html>
