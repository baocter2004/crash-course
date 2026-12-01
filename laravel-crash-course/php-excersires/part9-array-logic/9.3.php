<?php
declare(strict_types=1);

// Viết stats(array $arr): array trả ['max' => ..., 'min' => ..., 'second' => ...] , 
// tìm bằng một lần duyệt, không sort. second là số lớn thứ hai khác max ; 
// nếu không có thì là null . Mảng rỗng thì cả ba là null . 
// Thử [5, 9, 2, 9, 7] , [5, 5, 5] , [] .

function stats(array $array): array
{
    // nếu không có thì là null
    if ($array === []) {
        return [
            'max' => null,
            'min' => null,
            'second' => null,
        ];
    }

    $max = $min = $array[0];
    $second = null;

    // tìm bằng 1 lần duyệt foreach
    foreach ($array as $n) {
        if ($n > $max) {
            $second = $max;
            $max = $n;
        } elseif ($n !== $max && ($second === null || $n > $second)) {
            $second = $n;
        }

        if ($n < $min) {
            $min = $n;
        }
    }

    return [
        'max' => $max,
        'min' => $min,
        'second' => $second,
    ];
}

echo json_encode(stats([5, 9, 2, 9, 7])), "\n";
echo json_encode(stats([5, 5, 5])), "\n";
echo json_encode(stats([])), "\n";