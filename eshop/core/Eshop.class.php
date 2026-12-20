<?php
declare(strict_types=1);

final class Eshop
{
    private static PDO $db;

    public static function init(array $db): void
    {
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $db['HOST'], $db['PORT'] ?? 3306, $db['NAME']);
        self::$db = new PDO($dsn, $db['USER'], $db['PASS'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    // Имена процедур задаются в коде. Данные пользователя передаются отдельно.
    private static function call(string $sql, array $params = []): array
    {
        $stmt = self::$db->prepare($sql);
        try {
            $stmt->execute($params);
            return $stmt->columnCount() ? $stmt->fetchAll() : [];
        } finally {
            // CALL может вернуть несколько наборов. Освобождаем их до следующего запроса.
            $stmt->closeCursor();
        }
    }

    public static function addItemToCatalog(Book $book): void
    {
        self::call('CALL spAddItemToCatalog(?,?,?,?)',
            [$book->title, $book->author, $book->price, $book->pubyear]);
    }

    public static function getItemsFromCatalog(): Iterator
    {
        foreach (self::call('CALL spGetCatalog()') as $row) yield Book::fromRow($row);
    }

    public static function addItemToBasket(int $id): void
    {
        if (!self::call('CALL spGetItemsForBasket(?)', [(string)$id])) {
            throw new DomainException('Этой книги нет в каталоге.');
        }
        Basket::add($id);
    }

    public static function removeItemFromBasket(int $id, bool $one = false): void
    {
        Basket::remove($id, $one);
    }

    public static function getItemsFromBasket(): array
    {
        $counts = Basket::items();
        if (!$counts) return [];
        $rows = self::call('CALL spGetItemsForBasket(?)', [implode(',', array_keys($counts))]);
        $books = [];
        foreach ($rows as $row) {
            $book = Book::fromRow($row);
            $book->quantity = $counts[$book->id];
            $books[] = $book;
        }
        return $books;
    }

    public static function saveOrder(Order $order): void
    {
        if (!$order->items || $order->id !== Basket::id()) {
            throw new DomainException('Корзина пуста или была обновлена.');
        }
        self::$db->beginTransaction();
        try {
            self::call('CALL spSaveOrder(?,?,?,?,?)',
                [$order->id, $order->customer, $order->email, $order->phone, $order->address]);
            foreach ($order->items as $book) {
                self::call('CALL spSaveOrderedItems(?,?,?)', [$order->id, $book->id, $book->quantity]);
            }
            self::$db->commit();
        } catch (Throwable $error) {
            if (self::$db->inTransaction()) self::$db->rollBack();
            throw $error;
        }
        Basket::create();
    }

    public static function getOrders(): Iterator
    {
        foreach (self::call('CALL spGetOrders()') as $row) {
            $items = self::call('CALL spGetOrderedItems(?)', [$row['order_id']]);
            yield new Order($row['customer'], $row['email'], $row['phone'], $row['address'],
                $row['order_id'], $row['created'], array_map([Book::class, 'fromRow'], $items));
        }
    }

    public static function createHash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function userCheck(User $user): bool
    {
        return (bool)self::call('CALL spGetAdmin(?)', [$user->login]);
    }

    public static function userGet(User $user): User
    {
        $row = self::call('CALL spGetAdmin(?)', [$user->login])[0] ?? null;
        if (!$row) throw new DomainException('Неверный логин или пароль.');
        return new User($row['login'], $row['password'], $row['email'], (int)$row['id'], $row['created']);
    }

    public static function userAdd(User $user): void
    {
        if (!preg_match('/^[A-Za-z0-9_.-]{3,40}$/D', $user->login)
            || !filter_var($user->email, FILTER_VALIDATE_EMAIL) || strlen($user->email) > 190
            || strlen($user->password) < 10 || strlen($user->password) > 72 || !trim($user->password)) {
            throw new DomainException('Проверьте логин, почту и пароль длиной от 10 до 72 байт.');
        }
        if (self::userCheck($user)) throw new DomainException('Логин уже занят.');
        try {
            self::call('CALL spSaveAdmin(?,?,?)', [$user->login, self::createHash($user->password), $user->email]);
        } catch (PDOException $error) {
            if ($error->getCode() === '23000') throw new DomainException('Почта или логин уже заняты.');
            throw $error;
        }
    }

    public static function isAdmin(): bool
    {
        return isset($_SESSION['admin']);
    }

    public static function logIn(User $user): void
    {
        $admin = self::userGet($user);
        if (!password_verify($user->password, $admin->password)) {
            throw new DomainException('Неверный логин или пароль.');
        }
        session_regenerate_id(true);
        $_SESSION['admin'] = $admin->login;
        $_SESSION['csrf'] = bin2hex(random_bytes(24));
    }

    public static function logOut(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }
}
