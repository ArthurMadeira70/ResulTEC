<?php
include "conexao.php";

$gabarito_id = isset($_POST['gabarito_id']) ? intval($_POST['gabarito_id']) : 0;
$aluno = isset($_POST['aluno']) ? trim($_POST['aluno']) : "";
$respostas = array();
$comparar = array();
$erro_scanner = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $gabarito_id && $aluno) {

    // Verifica se foi enviada uma imagem para o scanner
    if (isset($_FILES['gabarito_img']) && $_FILES['gabarito_img']['error'] == 0) {
        $tmp_name = $_FILES['gabarito_img']['tmp_name'];
        $python_path = '"C:\\Program Files\\Python313\\python.exe"';
        $script_path = escapeshellarg(__DIR__ . '\\processa_gabarito.py');
        $imagem_path = escapeshellarg($tmp_name);

        $cmd = "$python_path $script_path $imagem_path";
        $saida = shell_exec($cmd);

        $json = json_decode($saida, true);
        if ($json && is_array($json)) {
            $respostas = $json;
        } else {
            $erro_scanner = "Erro ao processar a imagem: saída inválida do Python.";
        }
    }

    // Se não houver respostas do scanner, tenta pegar do formulário
    if (empty($respostas) && isset($_POST['respostas'])) {
        $respostas = $_POST['respostas'];
    }

    // Pega gabarito do banco
    $stmt = $pdo->prepare("
        SELECT questao, resposta 
        FROM gabaritos 
        WHERE nome_prova=(SELECT nome_prova FROM gabaritos WHERE id=?) 
          AND turma_id=(SELECT turma_id FROM gabaritos WHERE id=?)
        ORDER BY questao
    ");
    $stmt->execute(array($gabarito_id, $gabarito_id));
    $gabarito = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    // Salva respostas no banco e compara
    foreach ($gabarito as $q => $gRes) {
        $r = isset($respostas[$q]) ? strtoupper(substr($respostas[$q],0,1)) : '-';
        if (!in_array($r, array('A','B','C','D','E'))) $r = '-';

        $pdo->prepare("INSERT INTO respostas (gabarito_id, aluno, questao, resposta) VALUES (?,?,?,?)")
            ->execute(array($gabarito_id, $aluno, $q, $r));

        $comparar[$q] = array(
            'questao' => $q,
            'resposta' => $r,
            'gabarito' => $gRes,
            'correto' => ($r==$gRes)
        );
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Respostas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<a href="index.html" class="btn btn-secondary mb-3">🏠 Home</a> 
<a href="relatorio.php">Relatório de Provas</a>

<h2>✍️ Registrar Respostas</h2>

<?php if($erro_scanner): ?>
<div class="alert alert-danger"><?php echo $erro_scanner; ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="mb-4">
  <div class="mb-3">
    <label>Escolher Gabarito</label>
    <select name="gabarito_id" class="form-select" required onchange="this.form.submit()">
      <option value="">-- Selecione --</option>
      <?php
      $q = $pdo->query("
            SELECT g.id, g.nome_prova, t.ano, c.sigla 
            FROM gabaritos g
            JOIN turmas t ON t.id=g.turma_id
            JOIN cursos c ON c.id=t.curso_id
            WHERE g.questao = 1
            ORDER BY g.nome_prova, c.sigla, t.ano
        ");
      foreach($q as $g){
        $sel = ($gabarito_id==$g['id']) ? 'selected' : '';
        $turmaLabel = $g['ano']."º ".$g['sigla'];
        echo "<option value='".$g['id']."' $sel>".$g['nome_prova']." - ".$turmaLabel."</option>";
      }
      ?>
    </select>
  </div>

  <?php if($gabarito_id): ?>
  <div class="mb-3">
    <label>Aluno</label>
    <input type="text" name="aluno" class="form-control" required value="<?php echo htmlspecialchars($aluno); ?>">
  </div>

  <div class="mb-3">
    <label>Enviar imagem do gabarito (scanner)</label>
    <input type="file" name="gabarito_img" class="form-control" accept="image/*">
  </div>

  <div class="mb-3">
    <label>Respostas (A-E) - caso queira preencher manualmente</label>
    <?php
    $stmt = $pdo->prepare("
        SELECT questao 
        FROM gabaritos 
        WHERE nome_prova=(SELECT nome_prova FROM gabaritos WHERE id=?) 
          AND turma_id=(SELECT turma_id FROM gabaritos WHERE id=?)
        ORDER BY questao
    ");
    $stmt->execute(array($gabarito_id, $gabarito_id));
    $questoes = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach($questoes as $q){
        $val = isset($respostas[$q]) ? $respostas[$q] : '';
        echo "<input type='text' name='respostas[$q]' class='form-control mb-1' placeholder='Q$q' value='$val'>";
    }
    ?>
  </div>

  <button class="btn btn-primary" type="submit">Salvar e Comparar</button>
  <?php endif; ?>
</form>

<?php if(count($comparar)>0): ?>
<h3>📊 Resultado Comparativo</h3>
<div class="card mb-3">
    <div class="card-header"><strong>Resultado do Aluno</strong></div>
    <div class="card-body">
        <ul class="list-group">
        <?php foreach($comparar as $c): ?>
            <li class="list-group-item">
                Q<?php echo $c['questao']; ?> - Resposta: <?php echo $c['resposta']; ?> | Gabarito: <?php echo $c['gabarito']; ?> | 
                <?php echo $c['correto'] ? "✅" : (($c['resposta']=='-') ? "❌ (não respondeu)" : "❌"); ?>
            </li>
        <?php endforeach; ?>
        </ul>
    </div>
</div>
<?php endif; ?>

</body>
</html>
