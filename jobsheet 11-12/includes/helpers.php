<?php

/**
 * Escape data sebelum dicetak ke HTML untuk mencegah XSS.
 */
function e($value)
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}
