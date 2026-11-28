<?php
declare(strict_types=1);

// Задание 2. Несколько интерфейсов: Loggable и Storable

interface Loggable
{
    public function log(string $message): void;
    public function getLogs(): array;
}

interface Storable
{
    public function save(): bool;
    public function load(int $id): mixed;
}

class Article implements Loggable, Storable
{
    private array $logs = [];

    public function __construct(
        private string $title,
        private string $text,
    ) {}

    // --- Loggable ---
    public function log(string $message): void
    {
        $this->logs[] = $message;
    }

    public function getLogs(): array
    {
        return $this->logs;
    }

    // --- Storable ---
    public function save(): bool
    {
        // Имитация сохранения
        $this->log('Статья сохранена');
        return true;
    }

    public function load(int $id): mixed
    {
        // Заглушка вместо чтения из хранилища
        return ['id' => $id, 'title' => 'Заглушка', 'text' => 'Текст статьи №' . $id];
    }
}

// * Принимает любой объект, реализующий Storable
function process(Storable $item): void
{
    $ok = $item->save();
    echo 'process(): save() для ' . get_class($item) . ' вернул ' . var_export($ok, true) . PHP_EOL;
}

// ---- Демонстрация ----
$article = new Article('Заголовок', 'Текст статьи');

$article->log('Статья создана');
echo 'save(): ' . var_export($article->save(), true) . PHP_EOL;
echo 'load(5): ' . json_encode($article->load(5), JSON_UNESCAPED_UNICODE) . PHP_EOL;

process($article); // ещё одно сохранение через функцию

echo PHP_EOL . 'getLogs():' . PHP_EOL;
foreach ($article->getLogs() as $i => $line) {
    echo ($i + 1) . '. ' . $line . PHP_EOL;
}

echo PHP_EOL . 'Article instanceof Loggable: ' . var_export($article instanceof Loggable, true) . PHP_EOL;
echo 'Article instanceof Storable: ' . var_export($article instanceof Storable, true) . PHP_EOL;
