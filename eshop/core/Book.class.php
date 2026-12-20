<?php
declare(strict_types=1);

final class Book
{
    public function __construct(
        public string $title, public string $author, public string $price,
        public int $pubyear, public int $id = 0, public int $quantity = 1
    ) {}

    public static function fromRow(array $row): self
    {
        return new self($row['title'], $row['author'], (string)$row['price'],
            (int)$row['pubyear'], (int)$row['id'], (int)($row['quantity'] ?? 1));
    }

    public function totalCents(): int
    {
        return (int)round((float)$this->price * 100) * $this->quantity;
    }
}
