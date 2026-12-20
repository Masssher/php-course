<?php
declare(strict_types=1);

function newChallenge(): string
{
    $alphabet = 'ABCDEFGHJKMNPQRTUVWXYZ23456789';
    $code = '';
    for ($i = 0; $i < 5; ++$i) {
        $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
    }
    return $code;
}

function checkChallenge(array &$session, string $answer): bool
{
    $expected = $session['captcha'] ?? null;
    $issued = $session['issued'] ?? 0;
    // Попытку нельзя использовать повторно, даже при неправильном вводе.
    unset($session['captcha'], $session['issued']);
    return is_string($expected) && $issued >= time() - 300
        && hash_equals($expected, strtoupper(trim($answer)));
}
