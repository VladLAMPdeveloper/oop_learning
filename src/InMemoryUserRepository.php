<?php

final class InMemoryUserRepository implements UserRepository
{
    /**@var Person[] */
    private array $items = [];
    public function migrate(): void
    {}

    public function add(Person $person): void
    {
        $this->items[] = $person;
    }

    /** @return Person[] */
    public function all(): array
    {
        return $this->items;
    }
}
