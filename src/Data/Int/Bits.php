<?php

$and = function ($n1, $n2) {
    return (($n1 & $n2) << 32) >> 32;
};

$or = function ($n1, $n2) {
    return (($n1 | $n2) << 32) >> 32;
};

$xor = function ($n1, $n2) {
    return (($n1 ^ $n2) << 32) >> 32;
};

$shl = function ($n1, $n2) {
    return (($n1 << ($n2 & 31)) << 32) >> 32;
};

$shr = function ($n1, $n2) {
    return (($n1 << 32) >> 32) >> ($n2 & 31);
};

$zshr = function ($n1, $n2) {
    return ((($n1 & 0xffffffff) >> ($n2 & 31)) << 32) >> 32;
};

$complement = function ($n) {
    return ((~$n) << 32) >> 32;
};

$exports['and'] = $and;
$exports['or'] = $or;
$exports['xor'] = $xor;
$exports['shl'] = $shl;
$exports['shr'] = $shr;
$exports['zshr'] = $zshr;
$exports['complement'] = $complement;
return $exports;
