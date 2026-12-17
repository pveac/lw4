<?php

use App\BankAccount;
use App\UserManager;

require_once __DIR__ . '/vendor/autoload.php';

$account = new BankAccount(1000.0);
$account->deposit(500.0);
$account->withdraw(300.0);

echo 'Баланс: ' . $account->getBalance() . PHP_EOL;
echo 'Выписка:' . PHP_EOL;
foreach ($account->getStatement() as $t) {
    echo '[' . $t['time'] . '] ' . $t['name'] . ': ' . $t['message'] . PHP_EOL;
}

echo PHP_EOL;

$manager = new UserManager();
$manager->addUser('ivan@mail.ru', 'Иван Петров');
$manager->addUser('anna@yandex.ru', 'Анна Смирнова');

$user = $manager->getUser('ivan@mail.ru');
echo 'Поиск ivan@mail.ru: ' . ($user ?? 'не найден') . PHP_EOL;

$manager->removeUser('ivan@mail.ru');
$user = $manager->getUser('ivan@mail.ru');
echo 'После удаления: ' . ($user ?? 'не найден') . PHP_EOL;

try {
    $manager->addUser('anna@yandex.ru', 'Другая Анна');
} catch (InvalidArgumentException $e) {
    echo 'Ошибка: ' . $e->getMessage() . PHP_EOL;
}

try {
    $manager->addUser('john@gmail.com', 'John');
} catch (InvalidArgumentException $e) {
    echo 'Ошибка: ' . $e->getMessage() . PHP_EOL;
}
