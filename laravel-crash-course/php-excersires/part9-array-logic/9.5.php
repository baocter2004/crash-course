<?php
declare(strict_types=1);

// Bài 9.5
// Tìm cặp có tổng bằng K (hai cách)

// Cho mảng [1, 5, 3, 7, 4, 6, 2] và K = 8 . Tìm tất cả cặp phần tử có tổng bằng K bằng hai cách:
// pairsNested : hai vòng for lồng nhau.
// pairsWithSum : duyệt một lần, dùng mảng kết hợp làm "sổ" những số đã gặp. 
// Với mỗi số x , hỏi sổ xem K - x đã có chưa.
// In kết quả cả hai cách và so sánh. Giải thích vì sao cách 2 nhanh hơn.

$array = [1, 5, 3, 7, 4, 6, 2];
$K = 8;

// 2 vòng for lồng nhau
function pairsNested(array $array, int $k): array
{
    $result = [];
    $n = count($array);

    for ($i = 0; $i < $n; $i++) {
        for ($j = $i + 1; $j < $n; $j++) {
            if ($array[$i] + $array[$j] === $k) {
                $result[] = [$array[$i], $array[$j]];
            }
        }
    }
    return $result;
}

// Duyệt 1 lần, dùng mảng kết hợp làm "sổ"
function pairsWithSum(array $array, int $k): array
{
    $result = [];
    $seen = [];

    foreach($array as $a) {
        $need = $k - $a;
        
        if (isset($seen[$need])) {
            $result[] = [$need, $a];
        }

        $seen[$a] = true;
    }

    return $result;
}

echo "nested : " . json_encode(pairsNested($array, $K)) . "\n";
echo "hash : " . json_encode(pairsWithSum($array, $K)) . "\n";