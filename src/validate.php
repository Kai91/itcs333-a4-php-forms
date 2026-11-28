<?php
declare(strict_types=1);



function validate_required(string $v): bool
{
    $c = trim($v);
    if ($c !== '') {
        return true;
    }
    return false;
}

function validate_email(string $v): bool
{
    $v = trim($v);
    if(filter_var($v, FILTER_VALIDATE_EMAIL) !== false) {
        return true;
    }
    return false;
}

function validate_length(string $v, int $min, int $max): bool
{
    $length = mb_strlen($v);
    if ($length >= $min && $length <= $max) {
        return true;
    }
    return false;
}
