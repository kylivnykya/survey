<?php
// ===== Лабораторна робота №8: отримання даних з REST API =====
// Скрипт робить GET-запит до сервера, отримує відповідь у форматі JSON,
// перетворює її в об'єкт PHP і виводить усіх людей в одній HTML-таблиці.

// 1. Адреса API та GET-параметри
$parametry = [
    'user' => 'student',
    'pass' => 'p@ssw0rd',
];
// http_build_query() складає рядок "user=student&pass=p%40ssw0rd"
$adresa = 'http://lab.vntu.org/api-server/lab8.php?' . http_build_query($parametry);

// Налаштування запиту: метод GET і очікування не довше 10 секунд
$kontekst = stream_context_create([
    'http' => [
        'method' => 'GET',
        'timeout' => 10,
    ],
]);

// 2. Отримуємо JSON з сервера функцією file_get_contents()
// Знак @ прибирає попередження PHP, якщо сервер не відповідає (помилку обробляємо самі)
$json = @file_get_contents($adresa, false, $kontekst);

// Перетворюємо JSON-рядок в об'єкт PHP функцією json_decode()
$dani = null;
if ($json !== false) {
    $dani = json_decode($json);
}

// Якщо сервер не відповів або повернув не JSON, беремо резервний файл
if ($json !== false && $dani !== null) {
    $dzherelo = 'server';
} else {
    $dzherelo = 'rezerv';
    $dani = json_decode(file_get_contents(__DIR__ . '/lab8-rezerv.json'));
}

// 3. Об'єднуємо всі записи про людей в один масив
// Точний формат відповіді сервера заздалегідь невідомий: це може бути
// об'єкт з кількома масивами людей (наприклад, "students" і "teachers")
// або одразу список людей. Функція нижче обходить дані рекурсивно
// і підходить для обох випадків.
$lyudy = [];

function zibratyLyudej($vuzol, $grupa, &$lyudy)
{
    // Об'єкт перетворюємо на асоціативний масив "властивість => значення"
    if (is_object($vuzol)) {
        $vuzol = get_object_vars($vuzol);
    }
    if (!is_array($vuzol) || count($vuzol) == 0) {
        return;
    }

    // Перевіряємо, чи всі значення прості (рядки, числа),
    // і чи ключі є назвами полів, а не номерами 0, 1, 2...
    $vsiProsti = true;
    foreach ($vuzol as $kluch => $znachennya) {
        if (is_array($znachennya) || is_object($znachennya) || is_int($kluch)) {
            $vsiProsti = false;
        }
    }

    if ($vsiProsti) {
        // Це запис про одну людину: додаємо його до спільного масиву
        $vuzol['grupa'] = $grupa;
        $lyudy[] = $vuzol;
        return;
    }

    // Інакше заходимо всередину і шукаємо людей далі
    foreach ($vuzol as $kluch => $znachennya) {
        // Назва масиву (наприклад, "students") стає назвою групи
        $novaGrupa = is_int($kluch) ? $grupa : $kluch;
        zibratyLyudej($znachennya, $novaGrupa, $lyudy);
    }
}

zibratyLyudej($dani, '-', $lyudy);

// Збираємо назви всіх полів, щоб зробити заголовки таблиці
$stovpci = [];
foreach ($lyudy as $lyudyna) {
    foreach ($lyudyna as $pole => $znachennya) {
        if (!in_array($pole, $stovpci)) {
            $stovpci[] = $pole;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ЛР8: дані з REST API</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="menu">
    <a href="index.php" class="aktyvne">Дані з API</a>
    <a href="json.php">json.php</a>
    <a href="preview.php">preview.php</a>
</nav>

<main class="kartka">
    <h1>Дані з REST API</h1>
    <p class="opys">
        Запит: <code>GET <?php echo htmlspecialchars($adresa); ?></code>
    </p>

    <?php if ($dzherelo == 'server') { ?>
        <p class="status ok">Дані отримано з сервера lab.vntu.org.</p>
    <?php } else { ?>
        <p class="status uvaga">
            Сервер lab.vntu.org не відповів, тому показано дані з резервного файлу
            lab8-rezerv.json. Коли сервер запрацює, сторінка покаже справжні дані.
        </p>
    <?php } ?>

    <p>Усього записів про людей: <strong><?php echo count($lyudy); ?></strong></p>

    <div class="obgortka">
        <table>
            <tr>
                <th>№</th>
                <?php foreach ($stovpci as $stovpec) { ?>
                    <th><?php echo htmlspecialchars($stovpec); ?></th>
                <?php } ?>
            </tr>
            <?php foreach ($lyudy as $nomer => $lyudyna) { ?>
                <tr>
                    <td><?php echo $nomer + 1; ?></td>
                    <?php foreach ($stovpci as $stovpec) { ?>
                        <td><?php echo htmlspecialchars($lyudyna[$stovpec] ?? ''); ?></td>
                    <?php } ?>
                </tr>
            <?php } ?>
        </table>
    </div>
</main>

</body>
</html>
