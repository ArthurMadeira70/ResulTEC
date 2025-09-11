<?php
include "conexao.php";


$editRow = null;
if (isset($_GET['edit_prova']) && isset($_GET['turma_id'])) {
    $nome_prova = $_GET['edit_prova'];
    $turma_id = intval($_GET['turma_id']);

    $stmt = $pdo->prepare("SELECT * FROM gabaritos WHERE nome_prova=? AND turma_id=? ORDER BY questao");
    $stmt->execute(array($nome_prova, $turma_id));
    $editRow = $stmt->fetchAll(PDO::FETCH_ASSOC);
}


if (isset($_GET['del_prova']) && isset($_GET['turma_id'])) {
    $nome_prova = $_GET['del_prova'];
    $turma_id = intval($_GET['turma_id']);

    $stmt = $pdo->prepare("DELETE FROM gabaritos WHERE nome_prova=? AND turma_id=?");
    $stmt->execute(array($nome_prova, $turma_id));

    header("Location: cad_gabarito.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome_prova = trim($_POST['nome_prova']);
    $turma_id = intval($_POST['turma_id']);
    $respostas = isset($_POST['respostas']) ? $_POST['respostas'] : array();

    if (isset($_POST['editar']) && $_POST['editar'] == 1) {
        $pdo->prepare("DELETE FROM gabaritos WHERE nome_prova=? AND turma_id=?")->execute(array($nome_prova,$turma_id));
    }

    foreach($respostas as $questao => $resposta){
        $resposta = strtoupper(substr($resposta,0,1));
        if (!in_array($resposta, array('A','B','C','D','E'))) $resposta = null;
        $pdo->prepare("INSERT INTO gabaritos (nome_prova, turma_id, questao, resposta) VALUES (?,?,?,?)")
            ->execute(array($nome_prova, $turma_id, $questao, $resposta));
    }

    header("Location: cad_gabarito.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro de Gabaritos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
<a href="index.html" class="btn btn-secondary mb-3">🏠 Home</a>

<h2>📑 Cadastro de Gabaritos</h2>

<form method="post" class="mb-4">
  <input type="hidden" name="editar" value="<?php echo $editRow ? 1 : 0; ?>">

  <div class="mb-3">
    <label>Nome da Prova</label>
    <input type="text" name="nome_prova" class="form-control" required value="<?php echo $editRow ? htmlspecialchars($editRow[0]['nome_prova']) : ''; ?>">
  </div>

  <div class="mb-3">
    <label>Turma</label>
    <select name="turma_id" class="form-select" required>
      <?php
      $q = $pdo->query("SELECT t.id, c.sigla, t.ano FROM turmas t JOIN cursos c ON c.id=t.curso_id ORDER BY c.sigla, t.ano");
      foreach($q as $t){
        $selected = ($editRow && $editRow[0]['turma_id']==$t['id']) ? 'selected' : '';
        echo "<option value='".$t['id']."' $selected>".$t['ano']."º ".$t['sigla']."</option>";
      }
      ?>
    </select>
  </div>

  <div class="mb-3">
    <label>Respostas do Gabarito (A-E)</label>
    <?php
    $maxQuest = 10; 
    for($i=1;$i<=$maxQuest;$i++){
        $val = '';
        if($editRow){
            foreach($editRow as $row){
                if($row['questao']==$i) $val = $row['resposta'];
            }
        }
        echo "<input type='text' name='respostas[$i]' class='form-control mb-1' placeholder='Q$i' value='$val'>";
    }
    ?>
  </div>

  <button class="btn btn-success" type="submit">Salvar</button>
  <?php if($editRow): ?><a href="cad_gabarito.php" class="btn btn-secondary">Cancelar</a><?php endif; ?>
</form>

<h3>📄 Gabaritos Cadastrados</h3>

<?php
$gabs = $pdo->query("SELECT DISTINCT nome_prova, turma_id FROM gabaritos ORDER BY nome_prova");
foreach($gabs as $g){
    $stmt = $pdo->prepare("SELECT questao, resposta FROM gabaritos WHERE nome_prova=? AND turma_id=? ORDER BY questao");
    $stmt->execute(array($g['nome_prova'],$g['turma_id']));
    $questoes = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    $turma = $pdo->query("SELECT t.ano, c.sigla FROM turmas t JOIN cursos c ON c.id=t.curso_id WHERE t.id=".$g['turma_id'])->fetch();
    $turmaLabel = $turma['sigla']." ".$turma['ano']."º";

    echo "<div class='card mb-3'>";
    echo "<div class='card-header'><strong>".htmlspecialchars($g['nome_prova'])."</strong> - $turmaLabel</div>";
    echo "<div class='card-body'>";
    echo "<ul class='list-group mb-2'>";
    foreach($questoes as $q=>$r){
        echo "<li class='list-group-item'>Q$q: <strong>$r</strong></li>";
    }
    echo "</ul>";
    echo "<a href='cad_gabarito.php?edit_prova=".urlencode($g['nome_prova'])."&turma_id=".$g['turma_id']."' class='btn btn-warning btn-sm'>Editar</a> ";
    echo "<a href='cad_gabarito.php?del_prova=".urlencode($g['nome_prova'])."&turma_id=".$g['turma_id']."' class='btn btn-danger btn-sm' onclick=\"return confirm('Confirma exclusão?')\">Deletar</a>";
    echo "</div></div>";
}
?>
</body>
</html>
