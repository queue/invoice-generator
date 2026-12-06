<?php
declare(strict_types=1);

/**
 * Escape text before outputting it into HTML.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Format a numeric value as a US-style amount without a currency symbol.
 */
function money(float|int|string $value): string
{
    return number_format((float) $value, 2, '.', ',');
}