<?php
declare(strict_types=1);

final class Dialogue
{
    private int $farewells = 0;
    private ?int $lastYear = null;

    public function __construct(private readonly int $required = 3) {}

    public function finished(): bool
    {
        return $this->farewells >= $this->required;
    }

    public function reply(string $line): string
    {
        $line = trim($line);
        // Только отдельная строка «ПОКА!» продолжает серию.
        $this->farewells = preg_match('/^пока!$/iu', $line) ? $this->farewells + 1 : 0;
        if ($this->finished()) {
            return 'ДО СВИДАНИЯ, МИЛЫЙ!';
        }
        if (!str_ends_with($line, '!')) {
            return 'АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!';
        }
        do {
            $year = random_int(1930, 1950);
        } while ($year === $this->lastYear);
        $this->lastYear = $year;
        return "НЕТ, НИ РАЗУ С $year ГОДА!";
    }
}
