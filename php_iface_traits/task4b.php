<?php
declare(strict_types=1);

// Задание 4, часть Б. Трейт использует другой трейт

require_once __DIR__ . '/src/Loggable.php';

trait CrudOperations
{
    use Loggable; // трейт внутри трейта

    private array $records = [];
    private int $nextId = 1;

    public function create(string $title): int
    {
        $id = $this->nextId++;
        $this->records[$id] = $title;
        $this->log("Создана запись #{$id}: {$title}");
        return $id;
    }

    public function read(int $id): ?string
    {
        return $this->records[$id] ?? null;
    }

    public function delete(int $id): bool
    {
        if (!isset($this->records[$id])) {
            return false;
        }
        unset($this->records[$id]);
        $this->log("Удалена запись #{$id}");
        return true;
    }
}

class Product
{
    use CrudOperations; // получает методы и CrudOperations, и Loggable
}

// ---- Демонстрация ----
$product = new Product();

$id1 = $product->create('Ноутбук');
$id2 = $product->create('Мышь');
echo 'read(' . $id1 . '): ' . $product->read($id1) . PHP_EOL;
echo 'delete(' . $id2 . '): ' . var_export($product->delete($id2), true) . PHP_EOL;

$product->log('Ручная запись из Loggable'); // метод из вложенного трейта
echo PHP_EOL . 'Журнал (printLogs из Loggable):' . PHP_EOL;
$product->printLogs();

echo PHP_EOL . 'Методы обоих трейтов доступны:' . PHP_EOL;
foreach (['create', 'read', 'delete', 'log', 'printLogs'] as $m) {
    echo "  {$m}(): " . var_export(method_exists($product, $m), true) . PHP_EOL;
}

echo PHP_EOL . 'class_uses(Product):        ' . implode(', ', class_uses(Product::class)) . PHP_EOL;
echo 'class_uses(CrudOperations): ' . implode(', ', class_uses(CrudOperations::class)) . PHP_EOL;
