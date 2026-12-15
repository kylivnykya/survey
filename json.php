<?php
// ===== Бонусне завдання 1: json.php =====
// Скрипт читає всі анкети з лабораторної роботи №6 (папка survey)
// і виводить їх у форматі JSON: кожна анкета є окремим елементом масиву,
// а ім'я, email і кожна відповідь є окремими JSON-параметрами.

// Папка з анкетами. Сюди треба скопіювати файли з папки survey лабораторної №6.
$papka = __DIR__ . '/survey';

// Короткі назви параметрів для кожного питання анкети з ЛР6
$nazvyPytan = [
    'Який квест обираєте?' => 'kvest',
    'Формат гри:' => 'format',
    'Рівень складності:' => 'skladnist',
    'Скільки вас у команді?' => 'komanda',
    'Вік наймолодшого учасника:' => 'vik',
];

$ankety = [];

// glob() повертає список усіх файлів .json у папці
$fajly = glob($papka . '/*.json');
sort($fajly);

foreach ($fajly as $fajl) {
    // Бонусне завдання 2: розбираємо (парсимо) збережений файл анкети
    $vmist = file_get_contents($fajl);
    $anketa = json_decode($vmist, true);

    // Пошкоджений або порожній файл пропускаємо
    if (!is_array($anketa)) {
        continue;
    }

    // Окремі параметри: ім'я, email, дата
    $zapys = [
        'imya' => $anketa['imya'] ?? '',
        'email' => $anketa['email'] ?? '',
        'data_zapovnennya' => $anketa['data_zapovnennya'] ?? '',
    ];

    // Кожна відповідь стає окремим параметром (kvest, format, skladnist...)
    $nomer = 1;
    foreach ($anketa['vidpovidi'] ?? [] as $vidpovid) {
        $pytannya = $vidpovid['pytannya'];
        if (isset($nazvyPytan[$pytannya])) {
            $nazva = $nazvyPytan[$pytannya];
        } else {
            $nazva = 'pytannya_' . $nomer;
        }
        $zapys[$nazva] = $vidpovid['vidpovid'];
        $nomer++;
    }

    $ankety[] = $zapys;
}

// Повідомляємо браузеру, що це JSON, а не HTML
header('Content-Type: application/json; charset=utf-8');

// Виводимо масив анкет у форматі JSON (з українськими літерами і відступами)
echo json_encode($ankety, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
