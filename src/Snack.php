<?php

namespace ChocolateCore;

abstract class Snack
{
    protected string $name;
    protected string $chocolate;
    protected array $toppings = [];

    public function __construct(string $name, string $chocolate, array $toppings = [])
    {
        $this->name = $name;
        $this->chocolate = $chocolate;
        $this->toppings = $toppings;
    }

    public function prepare(): void
    {
        echo "Началось создание snack-а {$this->name}" . PHP_EOL;
        echo "Добавляется шоколад {$this->chocolate}" . PHP_EOL;
        echo "Добавлены начинки: " . implode(', ', $this->toppings) . PHP_EOL;
    }

    abstract public function cut(): void;

    public function getName(): string
    {
        return $this->name;
    }
}