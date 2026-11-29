<?php
declare(strict_types=1);

$categories = [
    'A' => 'Categoria A — motocicletas',
    'B' => 'Categoria B — veículos',
    'AB' => 'Categorias A e B',
];
$name = '';
$ageValue = '';
$category = '';
$errors = [];
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $ageValue = trim((string) ($_POST['age'] ?? ''));
    $category = (string) ($_POST['category'] ?? '');

    $nameLength = preg_match_all('/./us', $name);
    if ($name === '' || $nameLength === false || $nameLength > 80) {
        $errors[] = 'Informe um nome com até 80 caracteres.';
    }
    $age = filter_var($ageValue, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 120]]);
    if ($age === false) {
        $errors[] = 'Informe uma idade inteira entre 0 e 120.';
    }
    if (!array_key_exists($category, $categories)) {
        $errors[] = 'Selecione uma categoria válida.';
    }

    if ($errors === []) {
        $result = [
            'name' => $name,
            'eligible' => $age >= 18,
            'category' => $categories[$category],
        ];
    }
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Exercício de validação de formulário</title>
    <style>
        body { max-width: 42rem; margin: 3rem auto; padding: 0 1rem; color: #17243b; font: 1rem/1.55 system-ui, sans-serif; }
        label { display: block; margin-top: 1rem; font-weight: 700; }
        input, select, button { box-sizing: border-box; width: 100%; min-height: 2.75rem; margin-top: .35rem; padding: .55rem; font: inherit; }
        button { margin-top: 1.25rem; border: 0; border-radius: .5rem; background: #2d58d7; color: white; font-weight: 700; cursor: pointer; }
        .error { padding: .75rem; border-left: .25rem solid #b42318; background: #fff0ef; }
        .result { padding: .75rem; border-left: .25rem solid #26804b; background: #eaf7ef; }
        :focus-visible { outline: 3px solid #ef9d26; outline-offset: 2px; }
    </style>
</head>
<body>
    <main>
        <h1>Verificação didática de idade</h1>
        <p>Exemplo de formulário com validação no servidor. A regra etária é simplificada para fins de exercício e não substitui consulta oficial.</p>

        <?php if ($errors !== []): ?>
            <div class="error" role="alert">
                <strong>Revise os campos:</strong>
                <ul><?php foreach ($errors as $error): ?><li><?= escape($error) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <?php if ($result !== null): ?>
            <p class="result" role="status">
                <?= escape($result['name']) ?>: <?= $result['eligible'] ? 'atende ao limite de idade deste exemplo' : 'não atende ao limite de idade deste exemplo' ?> para <?= escape($result['category']) ?>.
            </p>
        <?php endif; ?>

        <form method="post" action="">
            <label for="name">Nome</label>
            <input id="name" name="name" type="text" maxlength="80" autocomplete="name" required value="<?= escape($name) ?>">

            <label for="age">Idade</label>
            <input id="age" name="age" type="number" min="0" max="120" step="1" inputmode="numeric" required value="<?= escape($ageValue) ?>">

            <label for="category">Categoria do exercício</label>
            <select id="category" name="category" required>
                <option value="">Selecione uma opção</option>
                <?php foreach ($categories as $value => $label): ?>
                    <option value="<?= escape($value) ?>" <?= $category === $value ? 'selected' : '' ?>><?= escape($label) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Verificar</button>
        </form>
    </main>
</body>
</html>
