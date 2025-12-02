<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Aluno</title>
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
          <li class="nav-item">
            <a class="nav-link" href="consultar.php">Consultar Aluno</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="apagar.php">Deletar Aluno</a>
          </li>
          <li class="nav-item active">
            <a class="nav-link" href="editar.php">Editar Aluno</a>
          </li>
        </ul>
      </div>
    </nav>

    <div class="card">
      <h5 class="card-header">Editar Alunos</h5>
      <div class="card-body">
        
        <?php
        $servidor="localhost";
        $usuario= "root";
        $senha="";
        $dbname="alunos";
        

        if (isset($_POST['buscar'])) {
            $id_aluno = $_POST['id_aluno'];

            $strcon = mysqli_connect($servidor, $usuario, $senha, $dbname);
            if (!$strcon) die('Erro ao conectar ao banco de dados');

            $consulta = "SELECT * FROM aluno WHERE id_aluno = '$id_aluno'";
            $resultado = mysqli_query($strcon, $consulta);
            
            if ($registro = mysqli_fetch_assoc($resultado)) {
                ?>
                <form name="EdicaoForm" action="editar.php" method="POST">
                    <input type="hidden" name="id_aluno" value="<?php echo htmlspecialchars($registro['id_aluno']); ?>">

                    <div class="input-group mb-3">
                        <span class="input-group-text">Nome: </span>
                        <input type="text" class="form-control" name="nome_aluno" value="<?php echo htmlspecialchars($registro['nome_aluno']); ?>" required>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Sobrenome: </span>
                        <input type="text" class="form-control" name="sobrenome_aluno" value="<?php echo htmlspecialchars($registro['sobrenome_aluno']); ?>" required>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Sexo: </span>
                        <select class="form-select" name="sexo_aluno" required> 
                            <option value="M" <?php echo ($registro['sexo_aluno'] == 'M') ? 'selected' : ''; ?>>Masculino</option>
                            <option value="F" <?php echo ($registro['sexo_aluno'] == 'F') ? 'selected' : ''; ?>>Feminino</option>
                            <option value="O" <?php echo ($registro['sexo_aluno'] == 'O') ? 'selected' : ''; ?>>Outro</option>
                        </select>
                    </div>
                    <button class="btn btn-success" type="submit" name="salvar_edicao">Salvar Alterações</button>
                </form>
                <?php
            } else {
                echo '<div class="alert alert-warning mt-3" role="alert">ID do aluno não encontrado.</div>';
                include 'form_busca.html';
            }
            mysqli_close($strcon);

        } elseif (isset($_POST['salvar_edicao'])) {
            $id_aluno = $_POST['id_aluno'];
            $nome = $_POST['nome_aluno'];
            $sobrenome = $_POST['sobrenome_aluno'];
            $sexo = $_POST['sexo_aluno'];

            $strcon = mysqli_connect($servidor, $usuario, $senha, $dbname);
            if (!$strcon) die('Erro ao conectar ao banco de dados');

            $update = "UPDATE aluno SET nome_aluno='$nome', sobrenome_aluno='$sobrenome', sexo_aluno='$sexo' WHERE id_aluno='$id_aluno'";
            
            if (mysqli_query($strcon, $update)) {
                echo '<div class="alert alert-success mt-3" role="alert">Dados do aluno atualizados com sucesso!</div>';
            } else {
                echo '<div class="alert alert-danger mt-3" role="alert">Erro ao atualizar dados: ' . mysqli_error($strcon) . '</div>';
            }
            mysqli_close($strcon);
            include 'form_busca.html';


        } else {
            include 'form_busca.html';
        }
        ?>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
    integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
    crossorigin="anonymous"></script>
</body>
</html>
