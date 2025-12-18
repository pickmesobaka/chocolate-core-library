<?php

namespace ChocolateCore;

abstract class ChocolateFactory
{
    abstract public function createSnack(string $type): Snack;

    public function orderSnack(string $type): Snack
    {
        $snack = $this->createSnack($type);
        $snack->prepare();
        $snack->cut();
        
        return $snack;
    }
}