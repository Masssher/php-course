<?php
declare(strict_types=1);

final class User
{
    public function __construct(
        public string $login, public string $password = '', public string $email = '',
        public int $id = 0, public string $created = ''
    ) {}
}
