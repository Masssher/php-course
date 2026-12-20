<?php
declare(strict_types=1);

final class Basket
{
    private static array $data = [];

    public static function init(): void
    {
        if (!self::read()) {
            self::create();
        }
    }

    public static function create(): void
    {
        self::$data = ['order-id' => bin2hex(random_bytes(16))];
        self::save();
    }

    public static function read(): bool
    {
        $raw = $_COOKIE['eshop'] ?? '';
        if (!is_string($raw) || strlen($raw) > 3500) return false;
        $basket = json_decode($raw, true, 3);
        if (!is_array($basket) || !is_string($basket['order-id'] ?? null)
            || !preg_match('/^[a-f0-9]{32}$/D', $basket['order-id']) || count($basket) > 101) {
            return false;
        }
        foreach ($basket as $id => $quantity) {
            if ($id === 'order-id') continue;
            if (!is_int($id) || $id < 1 || $id > 4294967295
                || !is_int($quantity) || $quantity < 1 || $quantity > 99) return false;
        }
        self::$data = $basket;
        return true;
    }

    public static function save(): void
    {
        setcookie('eshop', json_encode(self::$data, JSON_THROW_ON_ERROR), [
            'expires' => time() + 30 * 86400, 'path' => '/',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true, 'samesite' => 'Lax',
        ]);
    }

    public static function add(int $id): void
    {
        if (!isset(self::$data[$id]) && count(self::$data) > 100) {
            throw new DomainException('В корзине уже 100 разных книг.');
        }
        if ((self::$data[$id] ?? 0) >= 99) throw new DomainException('Не более 99 экземпляров одной книги.');
        self::$data[$id] = (self::$data[$id] ?? 0) + 1;
        self::save();
    }

    public static function remove(int $id, bool $one = false): void
    {
        if ($one && (self::$data[$id] ?? 0) > 1) self::$data[$id]--;
        else unset(self::$data[$id]);
        self::save();
    }

    public static function items(): array
    {
        $items = self::$data;
        unset($items['order-id']);
        return $items;
    }

    public static function id(): string
    {
        return self::$data['order-id'];
    }
}
