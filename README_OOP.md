Вступ до ООП у PHP 
=====================================================================

0. Що таке ООП і навіщо воно
----------------------------
Формально: ООП (об’єктно-орієнтоване програмування) — парадигма, у якій програма складається з об’єктів, що поєднують дані (властивості) та поведінку (методи).
Просто: ми описуємо “речі” з їх даними й діями, а не хаотичні функції. Це допомагає організувати код, розділити відповідальності та легше міняти/розширювати програму.

1. Інкапсуляція — ховаємо деталі, відкриваємо дверцята
-----------------------------------------------------
Формально: принцип, що обмежує прямий доступ до внутрішніх даних об’єкта та надає контрольовані методи для взаємодії.
Просто: сховали поля всередину, дали лише “кнопки” (методи) для безпечного використання.

Приклад:
```php
<?php
declare(strict_types=1);

class User {
    public function __construct(
        private string $name,
        private string $email
    ) {}

    public function getName(): string { return $this->name; }
    public function getEmail(): string { return $this->email; }
}

$user = new User('Iryna', 'user@example.com');
echo $user->getName() . ' (' . $user->getEmail() . ')';
```
Опис: поля `name` і `email` приватні — їх не змінити напряму. Доступ лише через гетери.

2. Спадкування — беремо спільне, додаємо своє
--------------------------------------------
Формально: механізм, що дозволяє створювати нові класи на базі існуючих, наслідуючи їх властивості/методи й додаючи специфічні.
Просто: зробили заготівку з базовими даними, а далі робимо “дітей” з нюансами без повторення спільного.

Приклад:
```php
<?php
declare(strict_types=1);

class Person {
    public function __construct(
        protected string $name,
        protected string $email
    ) {}
}

class User extends Person {}
class Admin extends Person {}
```
Опис: `User` і `Admin` автоматично мають `name` і `email` від `Person` без дубляжу коду.

3. Поліморфізм — одна команда, різна реакція
-------------------------------------------
Формально: здатність різних класів по-різному реалізувати один і той самий метод, зберігаючи спільний інтерфейс.
Просто: викликаємо одну функцію, а результат залежить від конкретного типу об’єкта.

Приклад:
```php
<?php
declare(strict_types=1);

abstract class Person {
    public function __construct(
        protected string $name,
        protected string $email
    ) {}
    abstract public function describeRole(): string;
    public function getName(): string { return $this->name; }
}

class User extends Person {
    public function describeRole(): string { return 'Звичайний користувач'; }
}

class Admin extends Person {
    public function describeRole(): string { return 'Адміністратор'; }
}

$people = [new User('Iryna', 'user@example.com'), new Admin('Andrii', 'admin@example.com')];
foreach ($people as $person) {
    echo $person->getName() . ': ' . $person->describeRole() . PHP_EOL;
}
```
Опис: один метод `describeRole()`, але різний результат залежно від класу.

4. Абстракція — каркас без деталей
----------------------------------
Формально: виділення суттєвих характеристик без реалізації деталей; абстрактний клас не можна створити напряму, він може містити абстрактні методи.
Просто: задаємо “форму” й вимоги, але кажемо: “конкретику напишуть нащадки”.

Приклад (продовження попереднього):
```php
abstract class Person {
    // ... як вище ...
    abstract public function describeRole(): string;
}
```
Опис: `Person` неможливо створити, поки не буде конкретного класу, який реалізує `describeRole()`. Це змушує кожного нащадка дати свою версію методу.

5. Інтерфейси — чистий контракт
-------------------------------
Формально: інтерфейс задає перелік методів без реалізації. Клас, що implements інтерфейс, повинен реалізувати всі методи.
Просто: список вимог, “що вміє робити” об’єкт, без коду “як”.

Приклад:
```php
<?php
declare(strict_types=1);

interface UserRepository {
    public function add(Person $person): void;
    /** @return Person[] */
    public function all(): array;
}

final class InMemoryUserRepository implements UserRepository {
    /** @var Person[] */
    private array $items = [];

    public function add(Person $person): void {
        $this->items[] = $person;
    }

    public function all(): array {
        return $this->items;
    }
}
```
Опис: код може працювати з типом `UserRepository`, не знаючи, як саме зберігаються дані. Реалізація в пам’яті — один варіант; можна легко підмінити іншою.

6. Dependency Inversion — працюй із розеткою, а не з дротами
-----------------------------------------------------------
Формально: залежності модулів мають бути від абстракцій, а не від конкретних реалізацій. Це один із принципів SOLID.
Просто: тримайся за “розетку” (інтерфейс), а не за конкретний “провід”. Тоді можна підключати різні “пристрої” без переробки всього.

Приклад:
```php
<?php
declare(strict_types=1);

function showAllUsers(UserRepository $repo): void {
    foreach ($repo->all() as $person) {
        echo $person->getName() . PHP_EOL;
    }
}

$repo = new InMemoryUserRepository();
$repo->add(new User('Iryna', 'user@example.com'));
showAllUsers($repo); // Пізніше можна підставити іншу реалізацію, код showAllUsers не змінюється
```
Опис: функція знає лише про інтерфейс `UserRepository`. Їй байдуже, чи це пам’ять, БД або файл.
