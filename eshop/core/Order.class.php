<?php
declare(strict_types=1);

final class Order
{
    /** @param Book[] $items */
    public function __construct(
        public string $customer, public string $email, public string $phone,
        public string $address, public string $id, public string $created = '',
        public array $items = []
    ) {}
}
