<?php
declare(strict_types=1);

class Admin extends Person {
    public function __construct(string $name, string $email) {
        parent::__construct($name, $email);
    }

    public function describeRole(): string {
        return 'Адміністратор із повними правами';
    }
}
