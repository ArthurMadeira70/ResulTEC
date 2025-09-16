<?php
include "conexao.php";

$turma_id = isset($_GET['turma_id']) ? intval($_GET['turma_id']) : 0;
$aluno = isset($_GET['aluno']) ? trim($_GET['aluno']) : "";


$gabarito = array();
$respostas_aluno = array();
$comparar = array();
$acertos = 0;

if ($turma_id) {
    $stmt = $pdo->prepare("SELECT DISTINCT nome_prova FROM gabaritos WHERE turma_id=?");
    $stmt->execute(array($turma_id));
    $provas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $nome_prova = "";
    if (count($provas) > 0) {
        $nome_prova = $provas[0]['nome_prova'];
    }

    if ($nome_prova && $aluno) {

        $stmt = $pdo->prepare("SELECT questao, resposta FROM gabaritos WHERE turma_id=? AND nome_prova=? ORDER BY questao");
        $stmt->execute(array($turma_id, $nome_prova));
        $gabarito = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);


        $stmt = $pdo->prepare("SELECT questao, resposta FROM respostas WHERE aluno=? AND gabarito_id IN (SELECT id FROM gabaritos WHERE turma_id=? AND nome_prova=?) ORDER BY questao");
        $stmt->execute(array($aluno, $turma_id, $nome_prova));
        $respostas_aluno = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);


        foreach ($gabarito as $q => $resposta_certa) {
            $resposta_aluno = isset($respostas_aluno[$q]) ? $respostas_aluno[$q] : "-";
            $status = ($resposta_aluno == $resposta_certa) ? "✅" : (($resposta_aluno == "-") ? "❌ (não respondeu)" : "❌");
            if ($status == "✅") $acertos++;

            $comparar[$q] = array(
                'questao' => $q,
                'resposta' => $resposta_aluno,
                'certa' => $resposta_certa,
                'status' => $status
            );
        }


        $stmt = $pdo->prepare("SELECT t.ano, c.sigla FROM turmas t JOIN cursos c ON c.id=t.curso_id WHERE t.id=?");
        $stmt->execute(array($turma_id));
        $turma_info = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

$turmas = $pdo->query("SELECT t.id, c.sigla, t.ano FROM turmas t JOIN cursos c ON c.id=t.curso_id ORDER BY c.sigla, t.ano")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Relatório por Turma e Aluno</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@400;500;700&display=swap" rel="stylesheet">
<style>
    body {
        background: linear-gradient(135deg, #00695c, #11301b, #539d58);
        min-height: 100vh;
        font-family: 'Red Hat Display', sans-serif;
    }
    h2 {
        text-align: center;
        font-weight: bold;
        margin-bottom: 30px;
        color: #fff;
        text-shadow: 1px 1px 4px rgba(0,0,0,0.3);
    }
    .card {
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    }
    .card-header {
        font-size: 1.1rem;
    }
    .btn-primary {
        background-color: #1e5631;
        border: none;
    }
    .btn-primary:hover {
        background-color: #28a745;
    }
</style>
</head>
<body class="container py-5">

<h2>📑 Relatório de Provas</h2>

<div class="card p-4 mb-4">
    <form method="get">
        <div class="mb-3">
            <label class="form-label">Selecionar Turma</label>
            <select name="turma_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- Selecione --</option>
                <?php foreach ($turmas as $t): ?>
                    <option value="<?php echo $t['id']; ?>" <?php echo ($t['id'] == $turma_id) ? "selected" : ""; ?>>
                        <?php echo $t['sigla'] . " " . $t['ano'] . "º"; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php if ($turma_id): ?>
        <div class="mb-3">
            <label class="form-label">Nome do Aluno</label>
            <input type="text" name="aluno" class="form-control" value="<?php echo htmlspecialchars($aluno); ?>">
        </div>
        <button type="submit" class="btn btn-primary w-100">🔎 Ver Relatório</button>
        <?php endif; ?>
    </form>
</div>

<?php if ($aluno && $turma_id && count($comparar) > 0): ?>
<div class="card mb-4">
    <div class="card-header bg-success text-white text-center">
        <strong>Aluno:</strong> <?php echo htmlspecialchars($aluno); ?> |
        <strong>Prova:</strong> <?php echo htmlspecialchars($nome_prova); ?> |
        <strong>Acertos:</strong> <?php echo $acertos . " / " . count($comparar); ?>
    </div>
    <div class="card-body">
        <table class="table table-bordered text-center align-middle">
            <thead class="table-success">
                <tr>
                    <th>Questão</th>
                    <th>Resposta do Aluno</th>
                    <th>Resposta Correta</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($comparar as $c): ?>
                <tr>
                    <td><?php echo $c['questao']; ?></td>
                    <td><?php echo $c['resposta']; ?></td>
                    <td><?php echo $c['certa']; ?></td>
                    <td><?php echo $c['status']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php elseif ($aluno && $turma_id): ?>
<div class="alert alert-danger text-center">⚠️ Nenhum dado encontrado para este aluno.</div>
<?php endif; ?>

<div class="text-center mt-4">
    <a href="cad_respostas.php" class="btn btn-secondary">voltar</a>
    <a href="index.html" class="btn btn-secondary">inicio</a>
</div>

</body>
</html>