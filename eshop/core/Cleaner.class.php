<?php
declare(strict_types=1);

final class Cleaner
{
    public static function str(string $field, int $limit): string
    {
        $value = $_POST[$field] ?? null;
        $text = is_string($value) ? trim(strip_tags($value)) : '';
        if ($text === '' || !mb_check_encoding($text) || mb_strlen($text) > $limit) {
            throw new DomainException('Заполните обязательные поля и проверьте длину значений.');
        }
        return $text;
    }

    public static function uint(string $field): int
    {
        $value = filter_var($_POST[$field] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$value) throw new DomainException('Нужно целое положительное число.');
        return $value;
    }

    public static function email(): string
    {
        $mail = self::str('email', 190);
        if (!filter_var($mail, FILTER_VALIDATE_EMAIL)) throw new DomainException('Проверьте адрес почты.');
        return $mail;
    }

    public static function password(): string
    {
        $password = $_POST['password'] ?? '';
        if (!is_string($password) || str_contains($password, chr(0)) || strlen($password) > 72) {
            throw new DomainException('Проверьте пароль.');
        }
        return $password;
    }
}
