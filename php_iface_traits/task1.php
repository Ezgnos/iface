<?php
declare(strict_types=1);

// Задание 1. Интерфейс Shape и полиморфизм

interface Shape
{
    public function area(): float;
    public function perimeter(): float;
}

class Rectangle implements Shape
{
    public function __construct(private float $a, private float $b) {}

    public function area(): float
    {
        return $this->a * $this->b;
    }

    public function perimeter(): float
    {
        return 2 * ($this->a + $this->b);
    }
}

class Square implements Shape
{
    public function __construct(private float $side) {}

    public function area(): float
    {
        return $this->side ** 2;
    }

    public function perimeter(): float
    {
        return 4 * $this->side;
    }
}

class Circle implements Shape
{
    public function __construct(private float $radius) {}

    public function area(): float
    {
        return pi() * $this->radius ** 2;
    }

    public function perimeter(): float
    {
        return 2 * pi() * $this->radius;
    }
}

class Triangle implements Shape
{
    public function __construct(private float $a, private float $b, private float $c) {}

    // Формула Герона
    public function area(): float
    {
        $p = $this->perimeter() / 2;
        return sqrt($p * ($p - $this->a) * ($p - $this->b) * ($p - $this->c));
    }

    public function perimeter(): float
    {
        return $this->a + $this->b + $this->c;
    }
}

// Массив объектов РАЗНЫХ классов, объединённых одним интерфейсом
$shapes = [
    new Rectangle(4, 6),
    new Square(3),
    new Circle(5),
    new Triangle(3, 4, 5),
];

foreach ($shapes as $shape) {
    echo sprintf(
        '%-10s площадь = %6.2f, периметр = %6.2f',
        get_class($shape),
        $shape->area(),
        $shape->perimeter()
    ) . PHP_EOL;
}

// Полиморфизм: код цикла не знает конкретных классов, ему достаточно интерфейса Shape.
echo PHP_EOL . 'Все элементы реализуют Shape: '
    . var_export(array_reduce($shapes, fn(bool $ok, object $s): bool => $ok && $s instanceof Shape, true), true)
    . PHP_EOL;
