<?php
// ===== Бонусне завдання 3: preview.php =====
// Скрипт отримує JSON з json.php через HTTP-запит (file_get_contents)
// і перетворює його на HTML-таблицю.

// Адреса json.php.
// Вбудований сервер PHP (php -S) обробляє лише один запит за раз, тому
// під час локального запуску json.php відкривається з другого сервера на порту 8001.
// На звичайному хостингу json.php береться з того самого сайту.
if (php_sapi_name() == 'cli-server') {
    $adresa = 'http://localhost:8001/json.php';
} else {
    $papkaSajtu = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    $adresa = 'http://' . $_SERVER['HTTP_HOST'] . $papkaSajtu . '/json.php';
}

$kontekst = stream_context_create([
    'http' => ['method' => 'GET', 'timeout' => 10],
]);

// Отримуємо JSON і перетворюємо його на масив PHP
$json = @file_get_contents($adresa, false, $kontekst);
$ankety = null;
if ($json !== false) {
    $ankety = json_decode($json, true);
}

// Назви стовпців таблиці
$stovpci = [
    'imya' => "Ім'я",
    'email' => 'Email',
    'kvest' => 'Квест',
    'format' => 'Формат',
    'skladnist' => 'Складність',
    'komanda' => 'Команда',
    'vik' => 'Вік',
    'data_zapovnennya' => 'Дата',
];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ЛР8: анкети квест-кімнати</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="menu">
    <a href="index.php">Дані з API</a>
    <a href="json.php">json.php</a>
    <a href="preview.php" class="aktyvne">preview.php</a>
</nav>

<main class="kartka">
    <h1>Анкети квест-кімнати</h1>
    <p class="opys">Дані отримано з <code><?php echo htmlspecialchars($adresa); ?></code></p>

    <?php if (!is_array($ankety)) { ?>
        <p class="status pomylka">
            Не вдалося отримати дані з json.php. Перевірте, що json.php доступний за адресою вище.
        </p>
    <?php } elseif (count($ankety) == 0) { ?>
        <p class="status uvaga">У папці survey ще немає жодної анкети.</p>
    <?php } else { ?>
        <p>Усього анкет: <strong><?php echo count($ankety); ?></strong></p>
        <div class="obgortka">
            <table>
                <tr>
                    <th>№</th>
                    <?php foreach ($stovpci as $nazva) { ?>
                        <th><?php echo $nazva; ?></th>
                    <?php } ?>
                </tr>
                <?php foreach ($ankety as $nomer => $anketa) { ?>
                    <tr>
                        <td><?php echo $nomer + 1; ?></td>
                        <?php foreach ($stovpci as $kluch => $nazva) { ?>
                            <td><?php echo htmlspecialchars($anketa[$kluch] ?? ''); ?></td>
                        <?php } ?>
                    </tr>
                <?php } ?>
            </table>
        </div>
    <?php } ?>
</main>

</body>
</html>
