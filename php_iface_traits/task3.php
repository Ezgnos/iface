<?php
declare(strict_types=1);

// Задание 3. Трейты «Логирование» и «Временные метки»

require_once __DIR__ . '/src/Loggable.php';
require_once __DIR__ . '/src/Timestampable.php';

class Order
{
    use Loggable, Timestampable;

    public function __construct(private string $item)
    {
        $this->setCreatedAt();
        $this->log("Создан заказ: {$item}");
    }
}

class User
{
    use Loggable; // только логирование

    public function __construct(private string $name)
    {
        $this->log("Создан пользователь: {$name}");
    }
}

// ---- Демонстрация ----
$order = new Order('Ноутбук');
$order->log('Заказ оплачен');

$user = new User('Анна');
$user->log('Вход в систему');

echo "Журнал заказа:" . PHP_EOL;
$order->printLogs();
echo 'Заказ создан: ' . $order->getCreatedAt()?->format('Y-m-d H:i:s') . PHP_EOL;

echo PHP_EOL . "Журнал пользователя:" . PHP_EOL;
$user->printLogs();

echo PHP_EOL . 'У User есть getCreatedAt()? ' . var_export(method_exists($user, 'getCreatedAt'), true) . PHP_EOL;
echo 'У Order есть getCreatedAt()? ' . var_export(method_exists($order, 'getCreatedAt'), true) . PHP_EOL;
