<?php

declare(strict_types=1);

interface UserRepository
{
    public function migrate():void;
    public function add(Person $person): void;
    /** @return Person[] */
    public function all(): array;
}
