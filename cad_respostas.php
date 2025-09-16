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
<title>Registrar Respostas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@400;500;700&display=swap" rel="stylesheet">

<style>
  body {
    background: linear-gradient(135deg, #00695c, #11301b, #539d58);
    min-height: 100vh;
    margin: 0;
    font-family: 'Red Hat Display', sans-serif;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 30px;
  }

  .container-box {
    background: #fff;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.25);
    width: 100%;
    max-width: 900px;
    animation: fadeIn 0.6s ease-in-out;
  }

  h2, h3 {
    font-weight: bold;
    color: #1b5e20;
    text-align: center;
    margin-bottom: 20px;
  }

  .btn-primary {
    background-color: #2e7d32;
    border: none;
  }
  .btn-primary:hover {
    background-color: #1b5e20;
  }

  .btn-secondary {
    background-color: #6c757d;
  }

  .card {
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.15);
  }

  .badge {
    font-size: 0.95rem;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>
</head>
<body>

<div class="container-box">

  <div class="d-flex justify-content-between mb-3">
    <a href="index.html" class="btn btn-secondary">voltar</a>
    <a href="relatorio.php" class="btn btn-outline-success">📑 Relatório de Provas</a>
  </div>

  <h2>✍️ Registrar Respostas</h2>

  <?php if($erro_scanner): ?>
  <div class="alert alert-danger"><?php echo $erro_scanner; ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" class="mb-4">
    <div class="mb-3">
      <label class="form-label fw-bold">Escolher Gabarito</label>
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
      <label class="form-label fw-bold">Aluno</label>
      <input type="text" name="aluno" class="form-control" required value="<?php echo htmlspecialchars($aluno); ?>">
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Enviar imagem do gabarito (scanner)</label>
      <input type="file" name="gabarito_img" class="form-control" accept="image/*">
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Respostas (A-E) - preencher manualmente</label>
      <div class="row g-2">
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
          echo "
          <div class='col-2'>
            <input type='text' name='respostas[$q]' 
                   class='form-control text-center text-uppercase' 
                   maxlength='1' placeholder='Q$q' value='$val'>
          </div>";
      }
      ?>
      </div>
    </div>

    <div class="text-center">
      <button class="btn btn-primary px-4" type="submit">💾 Salvar e Comparar</button>
    </div>
    <?php endif; ?>
  </form>

  <?php if(count($comparar)>0): ?>
  <h3>📊 Resultado Comparativo</h3>
  <div class="card mb-3">
      <div class="card-header bg-success text-white"><strong>Resultado do Aluno</strong></div>
      <div class="card-body">
          <div class="d-flex flex-wrap gap-2">
          <?php foreach($comparar as $c): ?>
              <span class="badge <?php echo $c['correto'] ? 'bg-success' : 'bg-danger'; ?> p-2">
                  Q<?php echo $c['questao']; ?> → Resp: <?php echo $c['resposta']; ?> | Gab: <?php echo $c['gabarito']; ?> 
                  <?php echo $c['correto'] ? "✅" : (($c['resposta']=='-') ? "❌ (vazio)" : "❌"); ?>
              </span>
          <?php endforeach; ?>
          </div>
      </div>
  </div>
  <?php endif; ?>
</div>

</body>
</html>

