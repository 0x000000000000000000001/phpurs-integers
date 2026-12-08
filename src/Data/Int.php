<?php

if (!\function_exists(__NAMESPACE__ . '\\phpurs_int_from_string_10')) {
    function phpurs_int_from_string_10(string $s): \Data\Maybe\Data_Maybe_Just|\Data\Maybe\Data_Maybe_Nothing
    {
        if ($s === '') {
            return \Data\Maybe\Data_Maybe_Nothing::$instance;
        }
        $c0 = $s[0];
        if ($c0 === '-') {
            $neg = true;
            $digits = \substr($s, 1);
        } elseif ($c0 === '+') {
            $neg = false;
            $digits = \substr($s, 1);
        } else {
            $neg = false;
            $digits = $s;
        }
        if ($digits === '' || !\ctype_digit($digits)) {
            return \Data\Maybe\Data_Maybe_Nothing::$instance;
        }
        if (\strlen($digits) <= 9) {
            $i = (int) $digits;
            return new \Data\Maybe\Data_Maybe_Just($neg ? -$i : $i);
        }
        $trimmed = \ltrim($digits, '0');
        if ($trimmed === '') {
            return new \Data\Maybe\Data_Maybe_Just(0);
        }
        if (\strlen($trimmed) > 10) {
            return \Data\Maybe\Data_Maybe_Nothing::$instance;
        }
        $i = (int) $trimmed;
        if ($neg) {
            $i = -$i;
        }
        if ($i < -2147483648 || $i > 2147483647) {
            return \Data\Maybe\Data_Maybe_Nothing::$instance;
        }
        return new \Data\Maybe\Data_Maybe_Just($i);
    }
}

$fromNumberImpl = function ($just, $nothing, $n) {
    if (!is_numeric($n) || is_nan($n) || is_infinite($n)) {
        return $nothing;
    }
    if ($n < PHP_INT_MIN || $n > PHP_INT_MAX) {
        return $nothing;
    }
    return @intval($n) == $n ? $just(@intval($n)) : $nothing;
};

$toNumber = function ($n) {
    return floatval($n);
};

$fromStringAsImpl = function ($just, $nothing, $radix, $s) {
    if ($s === '') {
        return $nothing;
    }
    $neg = false;
    $c0 = $s[0];
    if ($c0 === '-') {
        $neg = true;
        $digits = \substr($s, 1);
    } elseif ($c0 === '+') {
        $digits = \substr($s, 1);
    } else {
        $digits = $s;
    }
    if ($digits === '') {
        return $nothing;
    }
    if ($radix === 10) {
        if (!\ctype_digit($digits)) {
            return $nothing;
        }
        if (\strlen($digits) <= 9) {
            $i = (int) $digits;
            if ($neg) {
                $i = -$i;
            }
            return $just === ($GLOBALS['Data_Maybe_Just'] ?? null)
                ? new \Data\Maybe\Data_Maybe_Just($i)
                : $just($i);
        }
        $trimmed = \ltrim($digits, '0');
        if ($trimmed === '') {
            return $just === ($GLOBALS['Data_Maybe_Just'] ?? null)
                ? new \Data\Maybe\Data_Maybe_Just(0)
                : $just(0);
        }
        if (\strlen($trimmed) > 10) {
            return $nothing;
        }
        $i = (int) $trimmed;
    } else {
        static $validCache = [];
        if (!isset($validCache[$radix])) {
            $validCache[$radix] = $radix <= 10
                ? \substr('0123456789', 0, $radix)
                : '0123456789' . \substr('abcdefghijklmnopqrstuvwxyz', 0, $radix - 10) . \substr('ABCDEFGHIJKLMNOPQRSTUVWXYZ', 0, $radix - 10);
        }
        if (\strspn($digits, $validCache[$radix]) !== \strlen($digits)) {
            return $nothing;
        }
        $trimmed = \ltrim($digits, '0');
        if ($trimmed === '') {
            return $just === ($GLOBALS['Data_Maybe_Just'] ?? null)
                ? new \Data\Maybe\Data_Maybe_Just(0)
                : $just(0);
        }
        $len = \strlen($trimmed);
        if ($len > 32) {
            return $nothing;
        }
        if ($radix > 2 && $len > 12) {
            $f = \floatval(\base_convert($trimmed, $radix, 10));
            if ($f > 2147483648.0) {
                return $nothing;
            }
            $i = (int) $f;
        } else {
            $i = \intval($trimmed, $radix);
        }
    }
    if ($neg) {
        $i = -$i;
    }
    if ($i < -2147483648 || $i > 2147483647) {
        return $nothing;
    }
    return $just === ($GLOBALS['Data_Maybe_Just'] ?? null)
        ? new \Data\Maybe\Data_Maybe_Just($i)
        : $just($i);
};

$toStringAs = function ($radix, $i) {
    if ($i < 0) {
        return '-' . base_convert(-$i, 10, $radix);
    }
    return base_convert($i, 10, $radix);
};

$quot = function ($x, $y) {
    return intdiv($x, $y);
};

$rem = function ($x, $y) {
    return $x % $y;
};

$pow = function ($x, $y) {
    return @intval(pow($x, $y));
};

$exports['fromNumberImpl'] = $fromNumberImpl;
$exports['toNumber'] = $toNumber;
$exports['fromStringAsImpl'] = $fromStringAsImpl;
$exports['toStringAs'] = $toStringAs;
$exports['quot'] = $quot;
$exports['rem'] = $rem;
$exports['pow'] = $pow;
return $exports;
