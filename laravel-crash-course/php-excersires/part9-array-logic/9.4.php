<?php
declare(strict_types=1);

// Viết binarySearch(array $sorted, int $target, int &$steps = 0): int trả vị trí của $target trong mảng đã sắp tăng dần, 
// hoặc -1 nếu không có. Tham số &$steps (tham chiếu) trả về số bước lặp. 
// Viết thêm linearSearch có cùng chữ ký (duyệt từ đầu). 
// Với mảng range(1, 1000) tìm số 777 bằng cả hai và so sánh số bước. Thử cả số 5000 (không có).

function binarySearch(array $sorted, int $target, int &$steps = 0): int
{
    $low = 0;
    $high = count($sorted) - 1;
    $steps = 0;

    while ($low <= $high) {
        $steps++;
        $mid = intdiv($low + $high, 2);
        if ($sorted[$mid] === $target) {
            return $mid;
        }
        if ($sorted[$mid] < $target) {
            $low = $mid + 1;
        } else {
            $high = $mid - 1;
        }
    }
    return -1;
}


function linearSearch(array $arr, int $target, int &$steps = 0): int
{
    $steps = 0;
    foreach ($arr as $i => $x) {
        $steps++;
        if ($x === $target) {
            return $i;
        }
    }
    return -1;
}

$nums = range(1, 1000);
$binSteps = 0;
$linSteps = 0;
echo 'binary: vị trí ', binarySearch($nums, 777, $binSteps), ', ', $binSteps, " bước\n";
echo 'linear: vị trí ', linearSearch($nums, 777, $linSteps), ', ', $linSteps, " bước\n";
echo 'không có: ', binarySearch($nums, 5000), "\n";