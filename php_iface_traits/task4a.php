<?php
declare(strict_types=1);

// Задание 4, часть А. Конфликт трейтов

trait JsonExporter
{
    public function describe(): string
    {
        return json_encode(get_object_vars($this), JSON_UNESCAPED_UNICODE);
    }
}

trait XmlExporter
{
    public function describe(): string
    {
        $tag = strtolower((new ReflectionClass($this))->getShortName());
        $xml = "<{$tag}>";
        foreach (get_object_vars($this) as $key => $value) {
            $xml .= "<{$key}>" . htmlspecialchars((string) $value) . "</{$key}>";
        }
        return $xml . "</{$tag}>";
    }
}

class Report
{
    use JsonExporter, XmlExporter {
        JsonExporter::describe insteadof XmlExporter; // по умолчанию — JSON
        XmlExporter::describe as describeAsXml;       // XML — под другим именем
    }

    public function __construct(
        public string $title,
        public int $rows,
    ) {}
}

$report = new Report('Продажи за ноябрь', 120);

echo 'describe():       ' . $report->describe() . PHP_EOL;
echo 'describeAsXml():  ' . $report->describeAsXml() . PHP_EOL;

// Без блока insteadof PHP выдал бы Fatal error: Trait method XmlExporter::describe
// has not been applied as Report::describe, because of collision with JsonExporter::describe
