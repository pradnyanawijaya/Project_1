<?php

$result = '';
$error = '';
$expression = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $expression = trim($_POST['expression'] ?? '');

    if ($expression === '') {
        $error = 'Masukkan ekspresi terlebih dahulu.';
    } elseif (!preg_match('/^[0-9+\-.*\/()%\s\(\)\.]+$/', $expression)) {
        $error = 'Ekspresi mengandung karakter tidak valid.';
    } else {
        try {
            $evalStr = "return $expression;";
            $resultEval = @eval($evalStr);

            if ($resultEval === false && $resultEval !== 0) {
                $error = 'Ekspresi tidak valid.';
            } else {
                $result = $resultEval;
            }
        } catch (Throwable $e) {
            $error = 'Terjadi kesalahan.';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Calculator</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- File CSS terpisah -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="calc-container">
    <h3 class="text-center mb-3">Calculator</h3>

    <form method="POST">
        <input type="text" class="form-control mb-3" name="expression" 
                value="<?= htmlspecialchars($expression) ?>" placeholder="Masukkan angka...">

        <?php if ($result !== ''): ?>
            <div class="alert alert-success p-2 text-center">Hasil: <strong><?= $result ?></strong></div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger p-2 text-center"><?= $error ?></div>
        <?php endif; ?>

        <div class="row g-2">
            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="addChar('7')">7</button></div>
            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="addChar('8')">8</button></div>
            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="addChar('9')">9</button></div>
            <div class="col-3"><button type="button" class="btn btn-warning w-100" onclick="addChar('/')">÷</button></div>

            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="addChar('4')">4</button></div>
            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="addChar('5')">5</button></div>
            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="addChar('6')">6</button></div>
            <div class="col-3"><button type="button" class="btn btn-warning w-100" onclick="addChar('*')">×</button></div>

            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="addChar('1')">1</button></div>
            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="addChar('2')">2</button></div>
            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="addChar('3')">3</button></div>
            <div class="col-3"><button type="button" class="btn btn-warning w-100" onclick="addChar('-')">−</button></div>

            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="addChar('0')">0</button></div>
            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="addChar('.')">.</button></div>
            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="addChar('%')">%</button></div>
            <div class="col-3"><button type="button" class="btn btn-warning w-100" onclick="addChar('+')">+</button></div>

            <div class="col-4"><button type="button" class="btn btn-secondary w-100" onclick="deleteChar()">⌫</button></div>
            <div class="col-4"><button type="button" class="btn btn-danger w-100" onclick="clearField()">AC</button></div>
            <div class="col-4"><button class="btn btn-success w-100">=</button></div>
        </div>
    </form>
</div>

<script>
function addChar(ch) {
    const input = document.querySelector("input[name='expression']");
    input.value += ch;
}
function deleteChar() {
    const input = document.querySelector("input[name='expression']");
    input.value = input.value.slice(0, -1);
}
function clearField() {
    document.querySelector("input[name='expression']").value = "";
}
</script>

</body>
</html>
