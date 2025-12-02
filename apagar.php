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
          <li class="nav-item">
            <a class="nav-link" href="cadastro.php">Cadastrar Aluno</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="consultar.php">Consultar Aluno</a>
          </li>
          <li class="nav-item active">
            <a class="nav-link" href="">Deletar Aluno</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="editar.php">Editar Aluno</a>
          </li>
        </ul>
      </div>
    </nav>

    <div class="card">
      <h5 class="card-header">Exclusão de Alunos</h5>
      <div class="card-body">
        <form name="Cadastro" action="apagar.php" method="POST">
          <div class="input-group mb-3">
            <span class="input-group-text">ID: </span>
            <input type="text" class="form-control" placeholder="Digite o id do aluno" aria-label="ID do aluno"
              aria-describedby="id_aluno" name="id_aluno">
          </div>
          <button class="btn btn-danger" type="submit" name="apagar" id="apagar">Apagar</button>
          </a>
        </form>
      </div>
    </div>

<?php
 if (isset($_POST['apagar'])) {

   $pessoa=$_POST['id_aluno'];
   
   $servidor="localhost";
   $usuario= "root";
   $senha="";
   $dbname="alunos";
   
   $strcon=mysqli_connect($servidor, $usuario, $senha, $dbname) or die ('Erro ao cadastrar');
// 1. Prepare a declaração SQL
$stmt = $strcon->prepare("DELETE FROM aluno WHERE id_aluno = ?");

// 2. Bind the parameter (liga o parâmetro): "i" significa que o valor é um inteiro
$stmt->bind_param("i", $pessoa);

// 3. Execute a declaração
if ($stmt->execute()) {
    echo '<div class="alert alert-info mt-3" role="alert">Aluno removido com sucesso.</div>';
} else {
    echo '<div class="alert alert-danger mt-3" role="alert">Erro ao remover o aluno.</div>';
}

// 4. Feche a declaração
$stmt->close();

   mysqli_close($strcon);
  }

 
 
 ?>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
    integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
    crossorigin="anonymous"></script>
</body>

</html>